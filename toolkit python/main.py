"""
Oversharing Detective - alur inti di terminal.

Alur:
1. Skenario dummy dibaca dari berkas skenario.json
2. Pengguna mengetik keputusannya sendiri
3. Keputusan diproses oleh algoritma (kode stage1.py, stage2.py, stage3.py)
4. Feedback dan skor ditampilkan
"""

import json
import os

from stage1 import Segment, Stage1Game
from stage2 import OptionItem, SlotConfig, Stage2Game
from stage3 import PostField, PostScenario, Stage3Game

FOLDER = os.path.dirname(os.path.abspath(__file__))


def muat_skenario() -> dict:
    """Membaca skenario dummy dari berkas JSON."""
    path = os.path.join(FOLDER, "skenario.json")
    with open(path, encoding="utf-8") as f:
        return json.load(f)


def garis() -> None:
    print("-" * 70)


# ---------------------------------------------------------------- STAGE 1
def tampilkan_segmen(game: Stage1Game) -> None:
    for seg in game.segments:
        tanda = "[X]" if seg.id in game.crossed_ids else "[ ]"
        print(f"{tanda} {seg.id}: {seg.text}")


def jalankan_stage1(data: dict) -> int:
    game = Stage1Game([Segment(**s) for s in data["stage1"]])

    garis()
    print("STAGE 1 - Coret bagian yang terlalu pribadi")
    print("Ketik ID (contoh: s2) untuk mencoret / membatalkan coretan.")
    print("Ketik 'selesai' kalau sudah yakin.")
    garis()

    while True:
        tampilkan_segmen(game)
        pilihan = input("\nPilihanmu: ").strip().lower()
        if pilihan == "selesai":
            break
        hasil = game.toggle_segment(pilihan)
        if hasil["status"] == "error":
            print(hasil["message"])
        else:
            print("Pico:", hasil["dialogue"])
        print()

    hasil = game.confirm()
    garis()
    print("HASIL STAGE 1")
    print(f"Tepat: {hasil['correct_count']}/{hasil['total_segments']} | Skor: +{hasil['final_score']}")
    print(
        f"Sensitif tercoret: {hasil['correct_sensitive']}/{hasil['total_sensitive']} "
        f"| Salah coret aman: {hasil['wrong_safe_crossed']}"
    )
    for item in hasil["details"]:
        print(f"- [{item['label']}] {item['text']}")
        print(f"    Alasan: {item['reason']}")
    return hasil["final_score"]


# ---------------------------------------------------------------- STAGE 2
def jalankan_stage2(data: dict) -> int:
    slots = {}
    for kunci, isi in data["stage2"].items():
        nomor = int(kunci)
        slots[nomor] = SlotConfig(
            slot=nomor,
            title=isi["title"],
            options=[OptionItem(**o) for o in isi["options"]],
        )
    game = Stage2Game(slots)

    garis()
    print("STAGE 2 - Lengkapi caption dengan pilihan yang aman")
    garis()
    print(game.render_caption())

    for nomor in (1, 2):
        print()
        print(slots[nomor].title)
        for opsi in slots[nomor].options:
            print(f"  {opsi.id}: {opsi.text}")
        while True:
            pilihan = input("Pilih ID opsi: ").strip().lower()
            hasil = game.select_option(nomor, pilihan)
            if hasil["status"] == "selected":
                print("Pico:", hasil["dialogue"])
                break
            print(hasil["message"])

    hasil = game.confirm()
    garis()
    print("HASIL STAGE 2")
    print("Caption akhir:")
    print(hasil["caption"])
    print(f"Aman: {hasil['good_count']}/{hasil['total_slots']} | Skor: +{hasil['score']}")
    for item in hasil["details"]:
        print(f"- [Opsi {item['slot']} - {item['label']}] {item['reason']}")
    return hasil["score"]


# ---------------------------------------------------------------- STAGE 3
BAGIAN = [
    ("1", "foto", "Foto", "foto"),
    ("2", "caption", "Caption", "caption"),
    ("3", "additionalInfo", "Info Tambahan", "additional_info"),
    ("4", "metadata", "Metadata", "metadata"),
]


def isi_bagian(fld: PostField) -> str:
    potongan = [fld.title, fld.preview_text, fld.text, fld.original_text]
    return " - ".join(p for p in potongan if p)


def tampilkan_postingan(game: Stage3Game) -> None:
    post = game.posts[game.current_index]
    print()
    print(post.scenario_title)
    for nomor, _kunci, nama, atribut in BAGIAN:
        fld = getattr(post, atribut)
        status = "TERKUNCI" if fld.locked else fld.state.upper()
        print(f"  {nomor}. {nama} [{status}]")
        print(f"     {isi_bagian(fld)}")


def jalankan_stage3(data: dict) -> int:
    posts = [
        PostScenario(
            id=p["id"],
            scenario_title=p["scenario_title"],
            foto=PostField(**p["foto"]),
            caption=PostField(**p["caption"]),
            additional_info=PostField(**p["additional_info"]),
            metadata=PostField(**p["metadata"]),
        )
        for p in data["stage3"]
    ]
    game = Stage3Game(posts=posts)

    garis()
    print("STAGE 3 - Periksa postingan sebelum dikirim")
    print("Format: nomor bagian + aksi, contoh '3 modify' atau '4 delete'.")
    print("Aksi: keep (biarkan), modify (ubah/sensor), delete (hapus).")
    print("Ketik 'selesai' untuk mengonfirmasi postingan ini.")
    garis()

    hasil = None
    while True:
        tampilkan_postingan(game)
        while True:
            masukan = input("\nPilihanmu: ").strip()
            if masukan.lower() == "selesai":
                break
            bagian = masukan.split()
            peta = {nomor: kunci for nomor, kunci, _n, _a in BAGIAN}
            if len(bagian) != 2 or bagian[0] not in peta:
                print("Format salah. Contoh: 3 modify")
                continue
            res = game.set_field_state(peta[bagian[0]], bagian[1].lower())
            if res["status"] == "updated":
                print("Pico:", res["dialogue"])
            else:
                print(res["message"])
            tampilkan_postingan(game)

        hasil = game.confirm_current_post()
        print()
        print(f"Postingan {hasil['post_number']}/{hasil['total_posts']} -> Skor: {hasil['post_score']}/100")
        for d in hasil["details"]:
            print(f"- {d['field']}: {d['label']} ({d['reason']})")
        if hasil["dialogue"]:
            print("Pico:", hasil["dialogue"])

        if hasil["is_last_post"]:
            break
        game.go_to_next_post()

    garis()
    print("HASIL STAGE 3")
    print(f"Rata-rata skor stage: {hasil['avg_stage_score']}/100")
    return hasil["avg_stage_score"]


# ------------------------------------------------------------------ MAIN
def main() -> None:
    data = muat_skenario()
    print("=" * 70)
    print("OVERSHARING DETECTIVE - Pikir Sebelum Posting")
    print("=" * 70)

    skor1 = jalankan_stage1(data)
    input("\nTekan Enter untuk lanjut ke Stage 2...")
    skor2 = jalankan_stage2(data)
    input("\nTekan Enter untuk lanjut ke Stage 3...")
    skor3 = jalankan_stage3(data)

    garis()
    print("RINGKASAN AKHIR")
    print(f"Stage 1: {skor1}/100 | Stage 2: {skor2}/100 | Stage 3: {skor3}/100")
    print(f"Rata-rata: {round((skor1 + skor2 + skor3) / 3)}/100")
    garis()


if __name__ == "__main__":
    main()
