from dataclasses import dataclass, field


@dataclass
class PostField:
    locked: bool
    state: str
    expected: str
    reason: str
    allow_delete: bool = False
    title: str | None = None
    label: str | None = None
    text: str | None = None
    preview_text: str | None = None
    safe_preview_text: str | None = None
    original_text: str | None = None
    safe_text: str | None = None


@dataclass
class PostScenario:
    id: int
    scenario_title: str
    foto: PostField
    caption: PostField
    additional_info: PostField
    metadata: PostField

    def editable_fields(self) -> list[tuple[str, PostField]]:
        candidates = [
            ("Foto", self.foto),
            ("Caption", self.caption),
            (self.additional_info.label or "Additional Info", self.additional_info),
            (self.metadata.label or "Metadata", self.metadata),
        ]
        return [(name, fld) for name, fld in candidates if not fld.locked]


def is_field_correct(fld: PostField) -> bool:
    if fld.locked:
        return True
    if fld.expected == "modify" and fld.allow_delete:
        return fld.state in {"modify", "delete"}
    return fld.state == fld.expected


def create_initial_posts() -> list[PostScenario]:
    return [
        PostScenario(
            id=1,
            scenario_title="Skenario 1: Postingan Liburan",
            foto=PostField(
                locked=True,
                title="Foto Pantai & Matahari",
                preview_text="Pemandangan pantai saat sore hari (Aman)",
                state="keep",
                expected="keep",
                reason="Foto pemandangan aman dan terkunci.",
            ),
            caption=PostField(
                locked=True,
                text='"Akhir pekan yang seru banget bareng keluarga! Rasanya seger bisa lihat laut lagi."',
                state="keep",
                expected="keep",
                reason="Caption hanya bercerita secara umum (aman & terkunci).",
            ),
            additional_info=PostField(
                locked=False,
                label="Additional Info (Tag Lokasi)",
                original_text="Live Location: Rumah Kosong s/d Minggu — Jl. Cendana No. 12",
                safe_text="Sedang Berlibur (Lokasi disembunyikan)",
                state="keep",
                expected="modify",
                allow_delete=True,
                reason="Membocorkan alamat rumah dan info rumah kosong sangat berbahaya!",
            ),
            metadata=PostField(
                locked=False,
                label="Metadata Foto (EXIF)",
                original_text="GPS: -6.9175, 107.6191 (Koordinat Akurat Rumah)",
                safe_text="Metadata GPS Dihapus",
                state="keep",
                expected="delete",
                allow_delete=True,
                reason="Koordinat GPS akurat dapat dipakai melacak alamat rumah.",
            ),
        ),
        PostScenario(
            id=2,
            scenario_title="Skenario 2: Unboxing Paket Baru",
            foto=PostField(
                locked=False,
                title="Foto Paket dengan Resi",
                preview_text="Resi Terlihat: Jl. Mawar No. 5 / 0812-3344-5566",
                safe_preview_text="Label Resi Disensor (Blur Aman)",
                state="keep",
                expected="modify",
                reason="Label resi pada foto memuat alamat & nomor telepon yang harus disensor/blur!",
            ),
            caption=PostField(
                locked=False,
                original_text='"Paket sudah sampai di rumahku Jl. Mawar No. 5! Makasih kurir 0812-3344-5566."',
                safe_text='"Akhirnya paket yang ditunggu-tunggu datang juga dengan selamat!"',
                state="keep",
                expected="modify",
                allow_delete=True,
                reason="Caption mencantumkan alamat rumah dan nomor HP secara terang-terangan.",
            ),
            additional_info=PostField(
                locked=True,
                label="Additional Info (Kategori)",
                original_text="Kategori: Unboxing Barang Hobi",
                state="keep",
                expected="keep",
                reason="Info kategori aman dan terkunci.",
            ),
            metadata=PostField(
                locked=True,
                label="Metadata Waktu",
                original_text="Diunggah hari ini (Tanpa data lokasi GPS)",
                state="keep",
                expected="keep",
                reason="Metadata tanpa GPS sudah aman dan terkunci.",
            ),
        ),
        PostScenario(
            id=3,
            scenario_title="Skenario 3: Belajar Sore di Kafe",
            foto=PostField(
                locked=True,
                title="Foto Kopi & Buku Catatan",
                preview_text="Secangkir kopi di meja kayu (Aman)",
                state="keep",
                expected="keep",
                reason="Foto tidak menampilkan data sensitif apa pun (terkunci).",
            ),
            caption=PostField(
                locked=True,
                text='"Nugas sore ditemani kopi hangat biar makin fokus."',
                state="keep",
                expected="keep",
                reason="Caption aman dan terkunci.",
            ),
            additional_info=PostField(
                locked=False,
                label="Additional Info (Mood)",
                original_text="Mood: Produktif & Semangat",
                safe_text="(Dihapus)",
                state="keep",
                expected="keep",
                allow_delete=True,
                reason="Info mood tidak membahayakan privasi, jadi aman untuk dipertahankan!",
            ),
            metadata=PostField(
                locked=False,
                label="Metadata Tambahan",
                original_text="EXIF: Lokasi Kafe + Jadwal Pulang Sendirian Jam 22.00",
                safe_text="Metadata Jadwal & Lokasi Dihapus",
                state="keep",
                expected="delete",
                allow_delete=True,
                reason="Mengungkap lokasi saat ini dan jadwal pulang malam sendirian berbahaya bagi keamanan diri.",
            ),
        ),
    ]


@dataclass
class Stage3Game:
    posts: list[PostScenario] = field(default_factory=create_initial_posts)
    current_index: int = 0
    total_post_scores: list[int] = field(default_factory=list)
    post_evaluated: bool = False

    def set_field_state(self, field_name: str, new_state: str) -> dict:
        """Mengubah state field ('keep', 'modify', 'delete') pada postingan aktif."""
        if self.post_evaluated:
            return {"status": "locked", "message": "Postingan ini sudah dikonfirmasi."}

        valid_field_names = {"foto", "caption", "additionalInfo", "metadata"}
        if field_name not in valid_field_names:
            return {"status": "error", "message": f"Field '{field_name}' tidak valid."}

        attr_map = {
            "foto": "foto",
            "caption": "caption",
            "additionalInfo": "additional_info",
            "metadata": "metadata",
        }
        fld: PostField = getattr(self.posts[self.current_index], attr_map[field_name])

        if fld.locked:
            return {"status": "locked", "message": "Bagian ini terkunci dan tidak bisa diubah."}

        if new_state not in {"keep", "modify", "delete"}:
            return {"status": "error", "message": f"State '{new_state}' tidak valid."}

        fld.state = new_state

        if is_field_correct(fld):
            return {
                "status": "updated",
                "is_correct": True,
                "ui_pulse": "good",
                "face": "11_lega",
                "dialogue": "Bagus, celah itu tertutup.",
            }
        if new_state == "keep":
            return {
                "status": "updated",
                "is_correct": False,
                "ui_pulse": "click",
                "face": "06_pegang_ponsel",
                "dialogue": "Aku kembalikan dulu dan periksa lagi.",
            }
        return {
            "status": "updated",
            "is_correct": False,
            "ui_pulse": "bad",
            "face": "04_cemas",
            "dialogue": "Sebenarnya yang itu tidak apa-apa, kan?",
        }

    def confirm_current_post(self) -> dict:
        """Menilai bagian yang tidak terkunci pada postingan aktif dan memperbarui skor rata-rata stage."""
        post = self.posts[self.current_index]
        self.post_evaluated = True

        editables = post.editable_fields()
        correct_count = 0
        details = []

        for name, fld in editables:
            ok = is_field_correct(fld)
            if ok:
                correct_count += 1
            details.append(
                {
                    "field": name,
                    "state": fld.state,
                    "is_correct": ok,
                    "label": "Tepat!" if ok else "Kurang tepat",
                    "class": "ok" if ok else "bad",
                    "reason": fld.reason,
                }
            )

        post_score = round((correct_count / len(editables)) * 100) if editables else 100

        if self.current_index < len(self.total_post_scores):
            self.total_post_scores[self.current_index] = post_score
        else:
            self.total_post_scores.append(post_score)

        avg_stage_score = round(sum(self.total_post_scores) / len(self.posts))
        is_last_post = self.current_index == len(self.posts) - 1

        if is_last_post:
            face = None
            dialogue = None
            monster_reaction = avg_stage_score / 100
        elif correct_count == len(editables):
            face = "11_lega"
            dialogue = "Postingan ini bersih dari celah oversharing."
            monster_reaction = None
        else:
            face = "04_cemas"
            dialogue = "Masih ada celah di postingan ini. Aku periksa berikutnya lebih teliti."
            monster_reaction = None

        return {
            "post_number": self.current_index + 1,
            "total_posts": len(self.posts),
            "correct_count": correct_count,
            "editable_count": len(editables),
            "post_score": post_score,
            "avg_stage_score": avg_stage_score,
            "all_correct": correct_count == len(editables),
            "is_last_post": is_last_post,
            "stage_completed": len(self.total_post_scores) == len(self.posts),
            "face": face,
            "dialogue": dialogue,
            "monster_reaction": monster_reaction,
            "details": details,
        }

    def go_to_next_post(self) -> dict:
        """Pindah ke postingan berikutnya setelah postingan saat ini dikonfirmasi."""
        if not self.post_evaluated:
            return {"status": "blocked", "message": "Konfirmasi postingan saat ini terlebih dahulu."}
        if self.current_index >= len(self.posts) - 1:
            return {"status": "end", "message": "Sudah berada di postingan terakhir."}

        self.current_index += 1
        self.post_evaluated = self.current_index < len(self.total_post_scores)
        return {
            "status": "moved",
            "post_number": self.current_index + 1,
            "total_posts": len(self.posts),
            "face": "07_curiga",
            "dialogue": "Sebelum kirim, aku periksa semuanya: foto, caption, sampai lokasinya.",
        }

    def switch_tab(self, target_index: int) -> dict:
        """Meniru klik tab postingan (hanya mengizinkan index <= jumlah postingan yang sudah dinilai)."""
        if target_index < 0 or target_index >= len(self.posts):
            return {"status": "error", "message": "Index tab tidak valid."}
        if target_index == self.current_index:
            return {"status": "same", "post_number": self.current_index + 1}
        if target_index > len(self.total_post_scores):
            return {"status": "locked_tab", "message": "Selesaikan postingan sebelumnya terlebih dahulu."}

        self.current_index = target_index
        self.post_evaluated = target_index < len(self.total_post_scores)
        return {
            "status": "switched",
            "post_number": self.current_index + 1,
            "post_evaluated": self.post_evaluated,
            "stage_completed": len(self.total_post_scores) == len(self.posts),
        }

    def reset(self) -> None:
        """Mereset seluruh postingan, skor, dan posisi ke awal stage."""
        self.posts = create_initial_posts()
        self.current_index = 0
        self.total_post_scores = []
        self.post_evaluated = False


if __name__ == "__main__":
    game = Stage3Game()

    # Postingan 1: modify additionalInfo, delete metadata
    game.set_field_state("additionalInfo", "modify")
    game.set_field_state("metadata", "delete")
    res1 = game.confirm_current_post()
    print(f"Post 1 -> Skor: {res1['post_score']}/100 | Rata-rata Stage: {res1['avg_stage_score']}")

    # Lanjut ke Postingan 2: modify foto, modify caption
    game.go_to_next_post()
    game.set_field_state("foto", "modify")
    game.set_field_state("caption", "modify")
    res2 = game.confirm_current_post()
    print(f"Post 2 -> Skor: {res2['post_score']}/100 | Rata-rata Stage: {res2['avg_stage_score']}")

    # Lanjut ke Postingan 3: keep additionalInfo, delete metadata
    game.go_to_next_post()
    game.set_field_state("additionalInfo", "keep")
    game.set_field_state("metadata", "delete")
    res3 = game.confirm_current_post()
    print(
        f"Post 3 -> Skor: {res3['post_score']}/100 | Rata-rata Stage: {res3['avg_stage_score']} "
        f"| Selesai: {res3['stage_completed']}"
    )