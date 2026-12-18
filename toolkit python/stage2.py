from dataclasses import dataclass, field


@dataclass
class OptionItem:
    id: str
    text: str
    safe: bool
    reason: str


@dataclass
class SlotConfig:
    slot: int
    title: str
    options: list[OptionItem]


@dataclass
class Stage2Game:
    slots: dict[int, SlotConfig]
    chosen: dict[int, OptionItem | None] = field(default_factory=lambda: {1: None, 2: None})
    is_locked: bool = False

    def select_option(self, slot: int, option_id: str) -> dict:
        """Memilih opsi pada slot 1 atau 2 (meniru klik tombol di dalam modal)."""
        if self.is_locked:
            return {"status": "locked", "message": "Tahap sudah dikunci."}

        slot_cfg = self.slots.get(slot)
        if slot_cfg is None:
            return {"status": "error", "message": f"Slot {slot} tidak valid."}

        opt = next((o for o in slot_cfg.options if o.id == option_id), None)
        if opt is None:
            return {"status": "error", "message": f"Opsi '{option_id}' tidak ditemukan pada slot {slot}."}

        self.chosen[slot] = opt
        label = opt.text if len(opt.text) <= 22 else f"{opt.text[:22]}..."

        if opt.safe:
            return {
                "status": "selected",
                "slot": slot,
                "slot_text": opt.text,
                "button_label": label,
                "ui_pulse": "good",
                "face": "11_lega",
                "dialogue": "Cukup jelas, dan tetap aman.",
            }

        return {
            "status": "selected",
            "slot": slot,
            "slot_text": opt.text,
            "button_label": label,
            "ui_pulse": "bad",
            "face": "08_kaget_peringatan",
            "dialogue": "Tunggu! Itu bisa menunjukkan di mana dan kapan aku berada.",
        }

    def render_caption(self) -> str:
        """Merangkai teks caption dengan pilihan saat ini atau placeholder kosong."""
        s1 = self.chosen[1].text if self.chosen[1] else "_____"
        s2 = self.chosen[2].text if self.chosen[2] else "_____"
        return (
            '"Senang banget hari ini akhirnya bisa merayakan ulang tahun bareng keluarga! '
            f'Rencananya besok kami sekeluarga akan pergi berlibur ke {s1}. '
            'Untuk teman-teman yang mau ngucapin atau kirim kado digital, silakan hubungi aku lewat '
            f'{s2} ya! Terima kasih atas doanya!"'
        )

    def reset(self) -> None:
        """Mereset pilihan kedua slot dan membuka kunci tahap."""
        self.is_locked = False
        self.chosen = {1: None, 2: None}

    def confirm(self) -> dict:
        """Validasi kelengkapan slot, mengunci tahap, dan menghitung skor (0, 50, atau 100)."""
        if not self.chosen[1] or not self.chosen[2]:
            return {
                "status": "incomplete",
                "message": "Masih ada bagian yang kosong. Pilih kedua opsi dulu.",
                "face": "07_curiga",
            }

        self.is_locked = True

        good = 0
        details = []
        for slot_num in (1, 2):
            opt = self.chosen[slot_num]
            if opt.safe:
                good += 1
            details.append(
                {
                    "slot": slot_num,
                    "label": "Aman" if opt.safe else "Oversharing",
                    "class": "ok" if opt.safe else "bad",
                    "text": opt.text,
                    "reason": opt.reason,
                }
            )

        score = good * 50
        accuracy = good / 2

        return {
            "status": "confirmed",
            "good_count": good,
            "total_slots": 2,
            "score": score,
            "accuracy": accuracy,
            "all_safe": good == 2,
            "caption": self.render_caption(),
            "details": details,
        }


def create_stage_2_data() -> dict[int, SlotConfig]:
    return {
        1: SlotConfig(
            slot=1,
            title="Pop Up Opsi 1 — Tujuan & Waktu Liburan",
            options=[
                OptionItem(
                    id="1a",
                    text="luar kota selama beberapa hari (dan rumah akan kosong total dari tanggal 12-16)",
                    safe=False,
                    reason="Berbahaya! Memberitahu jadwal rumah kosong secara spesifik ke publik bisa memancing tindak kejahatan.",
                ),
                OptionItem(
                    id="1b",
                    text="suatu tempat yang sudah lama kami impikan bersama",
                    safe=True,
                    reason="Aman! Tetap bisa bercerita tentang liburan tanpa membocorkan lokasi detail atau kapan rumah kosong.",
                ),
                OptionItem(
                    id="1c",
                    text="Villa Mawar Blok D2 Puncak menggunakan mobil pelat B 1234 XYZ",
                    safe=False,
                    reason="Oversharing! Membagikan nama penginapan lengkap dan pelat nomor kendaraan membahayakan keselamatan.",
                ),
            ],
        ),
        2: SlotConfig(
            slot=2,
            title="Pop Up Opsi 2 — Cara Menghubungi",
            options=[
                OptionItem(
                    id="2a",
                    text="Direct Message (DM) akun ini",
                    safe=True,
                    reason="Aman! Mengarahkan komunikasi lewat DM menjaga nomor HP dan nomor rekening pribadimu tetap terlindungi.",
                ),
                OptionItem(
                    id="2b",
                    text="nomor WA pribadiku 0813-5544-3322 atau transfer ke No. Rek 1234567890",
                    safe=False,
                    reason="Oversharing! Menyebar nomor telepon pribadi dan rekening secara publik rentan terhadap penipuan & spam.",
                ),
                OptionItem(
                    id="2c",
                    text="datang langsung ke rumahku di Jl. Kenanga No. 8 RT 03",
                    safe=False,
                    reason="Berbahaya! Membuka alamat tempat tinggal ke ruang publik melanggar keamanan privasi pribadi.",
                ),
            ],
        ),
    }


if __name__ == "__main__":
    game = Stage2Game(create_stage_2_data())

    # Jika confirm dipanggil sebelum kedua slot terisi
    print(game.confirm())

    # Contoh pemilihan opsi aman pada slot 1 dan 2
    game.select_option(1, "1b")
    game.select_option(2, "2a")

    result = game.confirm()
    print(f"Aman: {result['good_count']}/{result['total_slots']} | Skor: +{result['score']}")
    print("Caption:", result["caption"])
    for item in result["details"]:
        print(f"- [Opsi {item['slot']} - {item['label']}] {item['reason']}")