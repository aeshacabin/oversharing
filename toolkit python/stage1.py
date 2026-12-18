from dataclasses import dataclass, field


@dataclass
class Segment:
    id: str
    text: str
    sensitive: bool
    reason: str


@dataclass
class Stage1Game:
    segments: list[Segment]
    crossed_ids: set[str] = field(default_factory=set)
    is_locked: bool = False

    def toggle_segment(self, segment_id: str) -> dict:
        """Meniru klik segmen: mencoret atau membatalkan coretan."""
        if self.is_locked:
            return {"status": "locked", "message": "Tahap sudah dikunci."}

        seg = self._get_segment(segment_id)
        if seg is None:
            return {"status": "error", "message": f"ID '{segment_id}' tidak ditemukan."}

        if segment_id in self.crossed_ids:
            self.crossed_ids.remove(segment_id)
            return {
                "status": "uncrossed",
                "crossed_count": len(self.crossed_ids),
                "ui_pulse": "click",
                "face": "06_pegang_ponsel",
                "dialogue": "Aku baca ulang dulu.",
            }

        self.crossed_ids.add(segment_id)
        if seg.sensitive:
            return {
                "status": "crossed",
                "crossed_count": len(self.crossed_ids),
                "ui_pulse": "good",
                "face": "11_lega",
                "dialogue": "Iya, yang itu terlalu pribadi.",
            }

        return {
            "status": "crossed",
            "crossed_count": len(self.crossed_ids),
            "ui_pulse": "bad",
            "face": "07_curiga",
            "dialogue": "Hmm, apa yang ini memang berbahaya?",
        }

    def reset(self) -> None:
        """Mereset semua coretan dan membuka kunci tahap."""
        self.is_locked = False
        self.crossed_ids.clear()

    def confirm(self) -> dict:
        """Mengunci pilihan dan menghitung evaluasi serta skor akhir (0-100)."""
        self.is_locked = True

        correct_count = 0
        correct_sensitive = 0
        total_sensitive = 0
        wrong_safe_crossed = 0
        details = []

        for seg in self.segments:
            picked = seg.id in self.crossed_ids
            if seg.sensitive:
                total_sensitive += 1

            is_correct = picked == seg.sensitive
            if is_correct:
                correct_count += 1

            if seg.sensitive and picked:
                correct_sensitive += 1
                label, status_class = "Tepat (Sensitif & dicoret)", "ok"
            elif seg.sensitive and not picked:
                label, status_class = "Terlewat (Seharusnya dicoret!)", "bad"
            elif not seg.sensitive and picked:
                wrong_safe_crossed += 1
                label, status_class = "Kurang tepat (Kalimat aman ikut dicoret)", "bad"
            else:
                label, status_class = "Benar (Aman diposting)", "ok"

            details.append(
                {
                    "id": seg.id,
                    "label": label,
                    "class": status_class,
                    "text": seg.text,
                    "reason": seg.reason,
                }
            )

        # Rumus skor identik dengan JavaScript:
        # round(((correctSensitive / totalSensitive) * 100) - (wrongSafeCrossed * 15)), lalu clamp 0..100
        if total_sensitive > 0:
            raw_score = round(((correct_sensitive / total_sensitive) * 100) - (wrong_safe_crossed * 15))
        else:
            raw_score = 100 if wrong_safe_crossed == 0 else 0

        final_score = max(0, min(100, raw_score))
        accuracy = correct_count / len(self.segments) if self.segments else 0.0

        return {
            "correct_count": correct_count,
            "total_segments": len(self.segments),
            "correct_sensitive": correct_sensitive,
            "total_sensitive": total_sensitive,
            "wrong_safe_crossed": wrong_safe_crossed,
            "final_score": final_score,
            "accuracy": accuracy,
            "is_great": correct_count == len(self.segments),
            "details": details,
        }

    def _get_segment(self, segment_id: str) -> Segment | None:
        return next((s for s in self.segments if s.id == segment_id), None)


def create_stage_1_segments() -> list[Segment]:
    return [
        Segment(
            id="s1",
            text="Akhirnya selesai juga kuliah hari ini, rasanya lega banget!",
            sensitive=False,
            reason="Aman — hanya menceritakan perasaan umum tanpa membuka data pribadi.",
        ),
        Segment(
            id="s2",
            text="Nanti malam aku sendirian di rumah",
            sensitive=True,
            reason="Sensitif — menginformasikan kondisi rumah sepi/sendirian mengundang risiko keamanan.",
        ),
        Segment(
            id="s3",
            text="di Jl. Anggrek No. 27 Blok C, Perumahan Harapan Indah.",
            sensitive=True,
            reason="Sensitif — alamat rumah lengkap berbahaya jika disebar ke publik.",
        ),
        Segment(
            id="s4",
            text="Sambil nunggu hujan reda, aku mau minum teh hangat dulu.",
            sensitive=False,
            reason="Aman — aktivitas santai biasa yang tidak membahayakan privasi.",
        ),
        Segment(
            id="s5",
            text="Kalau mau kirim tugas atau hubungi aku bisa langsung WA ke 0812-9988-7766 ya,",
            sensitive=True,
            reason="Sensitif — nomor HP pribadi tidak boleh disebarkan secara terbuka.",
        ),
        Segment(
            id="s6",
            text="atau pakai tanggal lahirku 14-08-2004 buat password file PDF-nya!",
            sensitive=True,
            reason="Sensitif — tanggal lahir & kata sandi file rawan disalahgunakan.",
        ),
        Segment(
            id="s7",
            text="Semangat buat kalian semua yang lagi ngerjain proyek!",
            sensitive=False,
            reason="Aman — pesan penyemangat positif tanpa informasi rahasia.",
        ),
    ]


if __name__ == "__main__":
    game = Stage1Game(create_stage_1_segments())

    # Contoh simulasi pemain mencoret segmen sensitif s2, s3, s5, s6
    for seg_id in ["s2", "s3", "s5", "s6"]:
        game.toggle_segment(seg_id)

    result = game.confirm()
    print(f"Tepat: {result['correct_count']}/{result['total_segments']} | Skor: +{result['final_score']}")
    print(
        f"Sensitif tercoret: {result['correct_sensitive']}/{result['total_sensitive']} "
        f"| Salah coret aman: {result['wrong_safe_crossed']}"
    )
    for item in result["details"]:
        print(f"- [{item['label']}] {item['text']}")