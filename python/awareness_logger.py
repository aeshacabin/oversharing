#!/usr/bin/env python3
"""Oversharing awareness classifier and SQLite log writer for Laravel MiniPBL."""

from __future__ import annotations

import argparse
from datetime import datetime, timezone
import json
from pathlib import Path
import sqlite3
import sys
from typing import Any

if hasattr(sys.stdin, "reconfigure"):
    sys.stdin.reconfigure(encoding="utf-8")
if hasattr(sys.stdout, "reconfigure"):
    sys.stdout.reconfigure(encoding="utf-8")
if hasattr(sys.stderr, "reconfigure"):
    sys.stderr.reconfigure(encoding="utf-8")

AWARENESS_THRESHOLD = 75.0
STAGE_NAMES: dict[int, str] = {
    1: "Lidah Tinta (Filter Kata Sensitif)",
    2: "Si Dua Mulut (Tanggapan Chat)",
    3: "Mata Pengintai (Foto & Privasi)",
    4: "Gema (Suara & Jejak Digital)",
}


def utc_now_str() -> str:
    """Return current UTC timestamp formatted for Laravel/SQLite."""
    return datetime.now(timezone.utc).strftime("%Y-%m-%d %H:%M:%S")


def clamp_score(value: Any) -> int:
    """Safely convert a raw score into an integer clamped between 0 and 100."""
    if value is None or value == "":
        return 0
    try:
        num = int(round(float(value)))
    except (TypeError, ValueError):
        return 0
    return max(0, min(100, num))


def _get_stage_val(mapping: Any, stage: int, default: Any = None) -> Any:
    if not isinstance(mapping, dict):
        return default
    if str(stage) in mapping:
        return mapping[str(stage)]
    if stage in mapping:
        return mapping[stage]
    return default


def evaluate_awareness(
    scores: dict[Any, Any] | None = None,
    done: dict[Any, Any] | None = None,
    is_final: bool = False,
    reviews: dict[Any, Any] | None = None,
) -> dict[str, Any]:
    """Compute stage totals, average, and oversharing awareness classification."""
    scores_map = scores if isinstance(scores, dict) else {}
    done_map = done if isinstance(done, dict) else {}
    reviews_map = reviews if isinstance(reviews, dict) else {}

    stage_scores: dict[int, int] = {
        s: clamp_score(_get_stage_val(scores_map, s, 0)) for s in (1, 2, 3, 4)
    }

    stage_done: dict[int, bool] = {}
    for s in (1, 2, 3, 4):
        raw_done = _get_stage_val(done_map, s, None)
        if raw_done is None:
            stage_done[s] = stage_scores[s] > 0
        else:
            stage_done[s] = bool(raw_done)

    completed_stages = 4 if is_final else sum(1 for s in (1, 2, 3, 4) if stage_done[s])
    total_score = sum(stage_scores.values())

    if completed_stages == 0:
        average_score = 0.0
        is_aware = False
        awareness_category = "Belum Selesai"
        awareness_level = "Menunggu Skor Stage"
    else:
        if is_final or completed_stages >= 4:
            average_score = round(total_score / 4.0, 2)
        else:
            done_scores = [stage_scores[s] for s in (1, 2, 3, 4) if stage_done[s]]
            average_score = round(sum(done_scores) / completed_stages, 2)

        is_aware = average_score >= AWARENESS_THRESHOLD
        awareness_category = "Aware" if is_aware else "Tidak Aware"
        if average_score >= 90.0:
            awareness_level = "Sangat Aware (Sangat Sadar Privasi)"
        elif average_score >= 75.0:
            awareness_level = "Aware (Sadar Bahaya Oversharing)"
        elif average_score >= 50.0:
            awareness_level = "Kurang Aware (Perlu Kewaspadaan)"
        else:
            awareness_level = "Tidak Aware (Rentan Oversharing)"

    stages_breakdown: dict[str, dict[str, Any]] = {}
    for s in (1, 2, 3, 4):
        sc = stage_scores[s]
        rev = _get_stage_val(reviews_map, s, None)
        entry: dict[str, Any] = {
            "name": STAGE_NAMES[s],
            "score": sc,
            "done": stage_done[s],
            "passed": sc >= AWARENESS_THRESHOLD,
        }
        if isinstance(rev, dict) and rev.get("summary"):
            entry["review_summary"] = str(rev["summary"])
        stages_breakdown[str(s)] = entry

    completed_candidates = [
        (s, stage_scores[s]) for s in (1, 2, 3, 4) if is_final or stage_done[s]
    ]
    weakest_stage: dict[str, Any] | None = None
    if completed_candidates:
        min_s, min_val = min(completed_candidates, key=lambda item: item[1])
        weakest_stage = {
            "stage": min_s,
            "name": STAGE_NAMES[min_s],
            "score": min_val,
        }

    if completed_stages == 0:
        summary = "Peserta terdaftar; belum ada skor stage yang tercatat."
    elif is_aware:
        summary = (
            f"Peserta menunjukkan kesadaran baik terhadap risiko oversharing "
            f"(rata-rata {average_score:.2f} dari {completed_stages} stage)."
        )
    else:
        weak_hint = (
            f" Perlu perhatian ekstra pada Stage {weakest_stage['stage']} ({weakest_stage['name']})."
            if weakest_stage
            else ""
        )
        summary = (
            f"Peserta belum cukup aware terhadap risiko oversharing "
            f"(rata-rata {average_score:.2f} dari {completed_stages} stage).{weak_hint}"
        )

    stage_details = {
        "stages": stages_breakdown,
        "weakest_stage": weakest_stage,
        "threshold": AWARENESS_THRESHOLD,
        "summary": summary,
    }

    return {
        "stage1_score": stage_scores[1],
        "stage2_score": stage_scores[2],
        "stage3_score": stage_scores[3],
        "stage4_score": stage_scores[4],
        "total_score": total_score,
        "average_score": average_score,
        "completed_stages": completed_stages,
        "is_aware": is_aware,
        "awareness_category": awareness_category,
        "awareness_level": awareness_level,
        "stage_details": stage_details,
    }


def _open_sqlite(db_path: str) -> sqlite3.Connection:
    path_obj = Path(db_path)
    if not path_obj.exists():
        raise FileNotFoundError(f"SQLite database not found: {db_path}")
    conn = sqlite3.connect(str(path_obj), timeout=10.0)
    conn.row_factory = sqlite3.Row
    conn.execute("PRAGMA busy_timeout = 5000;")
    return conn


def _parse_json_col(raw: Any) -> dict[str, Any]:
    if isinstance(raw, dict):
        return raw
    if isinstance(raw, str) and raw.strip():
        try:
            decoded = json.loads(raw)
            if isinstance(decoded, dict):
                return decoded
        except json.JSONDecodeError:
            pass
    return {}


def save_awareness_log(db_path: str, payload: dict[str, Any]) -> dict[str, Any]:
    """Insert or update a participant awareness log entry in SQLite."""
    conn = _open_sqlite(db_path)
    try:
        cur = conn.cursor()
        log_id = payload.get("log_id")
        session_token = str(payload.get("session_token") or "").strip() or None

        existing: sqlite3.Row | None = None
        if log_id:
            existing = cur.execute(
                "SELECT * FROM game_awareness_logs WHERE id = ?", (int(log_id),)
            ).fetchone()
        if existing is None and session_token:
            existing = cur.execute(
                "SELECT * FROM game_awareness_logs WHERE session_token = ? ORDER BY id DESC LIMIT 1",
                (session_token,),
            ).fetchone()

        incoming_scores = payload.get("scores") if isinstance(payload.get("scores"), dict) else {}
        incoming_done = payload.get("done") if isinstance(payload.get("done"), dict) else {}
        replace_scores = bool(payload.get("replace_scores", False))

        merged_scores: dict[str, int] = {}
        merged_done: dict[str, bool] = {}
        existing_details = _parse_json_col(existing["stage_details"]) if existing else {}
        existing_stages = existing_details.get("stages") if isinstance(existing_details.get("stages"), dict) else {}

        for s in (1, 2, 3, 4):
            key = str(s)
            in_val = _get_stage_val(incoming_scores, s, None)
            if in_val is not None:
                merged_scores[key] = clamp_score(in_val)
            elif existing is not None and not replace_scores:
                merged_scores[key] = clamp_score(existing[f"stage{s}_score"])
            else:
                merged_scores[key] = 0

            in_done = _get_stage_val(incoming_done, s, None)
            if in_done is not None:
                merged_done[key] = bool(in_done)
            elif key in existing_stages and isinstance(existing_stages[key], dict) and not replace_scores:
                merged_done[key] = bool(existing_stages[key].get("done", False))

        is_final = bool(payload.get("is_final", False))
        reviews = payload.get("reviews") if isinstance(payload.get("reviews"), dict) else {}
        eval_res = evaluate_awareness(
            scores=merged_scores,
            done=merged_done,
            is_final=is_final,
            reviews=reviews,
        )

        category = str(payload.get("category") or (existing["category"] if existing else "mahasiswa")).strip()
        name = str(payload.get("name") or (existing["name"] if existing else "Anonim")).strip()

        jurusan = payload.get("jurusan")
        if jurusan is None and existing is not None:
            jurusan = existing["jurusan"]
        jurusan = str(jurusan).strip() if jurusan not in (None, "") else None

        program_studi = payload.get("program_studi")
        if program_studi is None and existing is not None:
            program_studi = existing["program_studi"]
        program_studi = str(program_studi).strip() if program_studi not in (None, "") else None

        now = utc_now_str()
        completed_at = existing["completed_at"] if existing is not None else None
        if (is_final or eval_res["completed_stages"] >= 4) and not completed_at:
            completed_at = now

        details_json = json.dumps(eval_res["stage_details"], ensure_ascii=False)

        if existing is not None:
            row_id = int(existing["id"])
            cur.execute(
                """
                UPDATE game_awareness_logs
                SET session_token = ?,
                    category = ?,
                    name = ?,
                    jurusan = ?,
                    program_studi = ?,
                    stage1_score = ?,
                    stage2_score = ?,
                    stage3_score = ?,
                    stage4_score = ?,
                    total_score = ?,
                    average_score = ?,
                    completed_stages = ?,
                    is_aware = ?,
                    awareness_category = ?,
                    awareness_level = ?,
                    stage_details = ?,
                    completed_at = ?,
                    updated_at = ?
                WHERE id = ?
                """,
                (
                    session_token or existing["session_token"],
                    category,
                    name,
                    jurusan,
                    program_studi,
                    eval_res["stage1_score"],
                    eval_res["stage2_score"],
                    eval_res["stage3_score"],
                    eval_res["stage4_score"],
                    eval_res["total_score"],
                    eval_res["average_score"],
                    eval_res["completed_stages"],
                    1 if eval_res["is_aware"] else 0,
                    eval_res["awareness_category"],
                    eval_res["awareness_level"],
                    details_json,
                    completed_at,
                    now,
                    row_id,
                ),
            )
            created_at = existing["created_at"]
        else:
            cur.execute(
                """
                INSERT INTO game_awareness_logs (
                    session_token, category, name, jurusan, program_studi,
                    stage1_score, stage2_score, stage3_score, stage4_score,
                    total_score, average_score, completed_stages,
                    is_aware, awareness_category, awareness_level,
                    stage_details, completed_at, created_at, updated_at
                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                """,
                (
                    session_token,
                    category,
                    name,
                    jurusan,
                    program_studi,
                    eval_res["stage1_score"],
                    eval_res["stage2_score"],
                    eval_res["stage3_score"],
                    eval_res["stage4_score"],
                    eval_res["total_score"],
                    eval_res["average_score"],
                    eval_res["completed_stages"],
                    1 if eval_res["is_aware"] else 0,
                    eval_res["awareness_category"],
                    eval_res["awareness_level"],
                    details_json,
                    completed_at,
                    now,
                    now,
                ),
            )
            row_id = int(cur.lastrowid)
            created_at = now

        conn.commit()
        return {
            "ok": True,
            "log_id": row_id,
            "session_token": session_token,
            "category": category,
            "name": name,
            "jurusan": jurusan,
            "program_studi": program_studi,
            **eval_res,
            "completed_at": completed_at,
            "created_at": created_at,
            "updated_at": now,
        }
    finally:
        conn.close()


def list_awareness_logs(db_path: str, limit: int = 50) -> dict[str, Any]:
    """Read recent participant awareness logs and aggregate summary statistics."""
    conn = _open_sqlite(db_path)
    try:
        safe_limit = max(1, min(200, int(limit)))
        rows = conn.execute(
            "SELECT * FROM game_awareness_logs ORDER BY id DESC LIMIT ?",
            (safe_limit,),
        ).fetchall()

        counts_row = conn.execute(
            """
            SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN awareness_category = 'Aware' THEN 1 ELSE 0 END) AS aware_count,
                SUM(CASE WHEN awareness_category = 'Tidak Aware' THEN 1 ELSE 0 END) AS not_aware_count,
                SUM(CASE WHEN awareness_category = 'Belum Selesai' THEN 1 ELSE 0 END) AS pending_count
            FROM game_awareness_logs
            """
        ).fetchone()

        logs: list[dict[str, Any]] = []
        for r in rows:
            logs.append(
                {
                    "id": int(r["id"]),
                    "session_token": r["session_token"],
                    "category": r["category"],
                    "name": r["name"],
                    "jurusan": r["jurusan"],
                    "program_studi": r["program_studi"],
                    "stage1_score": int(r["stage1_score"]),
                    "stage2_score": int(r["stage2_score"]),
                    "stage3_score": int(r["stage3_score"]),
                    "stage4_score": int(r["stage4_score"]),
                    "total_score": int(r["total_score"]),
                    "average_score": float(r["average_score"]),
                    "completed_stages": int(r["completed_stages"]),
                    "is_aware": bool(r["is_aware"]),
                    "awareness_category": r["awareness_category"],
                    "awareness_level": r["awareness_level"],
                    "stage_details": _parse_json_col(r["stage_details"]),
                    "completed_at": r["completed_at"],
                    "created_at": r["created_at"],
                    "updated_at": r["updated_at"],
                }
            )

        summary = {
            "total": int(counts_row["total"] or 0) if counts_row else 0,
            "aware_count": int(counts_row["aware_count"] or 0) if counts_row else 0,
            "not_aware_count": int(counts_row["not_aware_count"] or 0) if counts_row else 0,
            "pending_count": int(counts_row["pending_count"] or 0) if counts_row else 0,
        }

        return {"ok": True, "summary": summary, "logs": logs}
    finally:
        conn.close()


def _read_payload(args: argparse.Namespace) -> dict[str, Any]:
    if args.stdin:
        raw = sys.stdin.read()
        return json.loads(raw) if raw.strip() else {}
    if args.payload:
        return json.loads(args.payload)
    return {}


def main() -> int:
    parser = argparse.ArgumentParser(description="Oversharing Awareness Logger")
    parser.add_argument("--mode", choices=["save", "evaluate", "list"], required=True)
    parser.add_argument("--db", default="", help="Path to SQLite database file")
    parser.add_argument("--stdin", action="store_true", help="Read JSON payload from stdin")
    parser.add_argument("--payload", default="", help="Inline JSON payload")
    parser.add_argument("--limit", type=int, default=50, help="Max rows for --mode list")
    args = parser.parse_args()

    try:
        if args.mode == "list":
            if not args.db:
                raise ValueError("--db is required for --mode list")
            out = list_awareness_logs(args.db, args.limit)
        elif args.mode == "evaluate":
            payload = _read_payload(args)
            res = evaluate_awareness(
                scores=payload.get("scores"),
                done=payload.get("done"),
                is_final=bool(payload.get("is_final", False)),
                reviews=payload.get("reviews"),
            )
            out = {"ok": True, **res}
        else:
            if not args.db:
                raise ValueError("--db is required for --mode save")
            payload = _read_payload(args)
            out = save_awareness_log(args.db, payload)

        print(json.dumps(out, ensure_ascii=False))
        return 0
    except Exception as exc:  # noqa: BLE001
        print(json.dumps({"ok": False, "error": str(exc)}, ensure_ascii=False), file=sys.stderr)
        return 1


if __name__ == "__main__":
    raise SystemExit(main())
