# Sistem motion

Lihat [rilis Orbital Studio dan hasil QA terbaru](SPATIAL_STUDIO.md). Bagian di bawah mendokumentasikan iterasi sebelumnya.

| Interaksi | Implementasi |
|---|---|
| Tekan kartu | Skala 98,5% dan durasi 100 ms |
| Buka detail | View Transition dengan nama berdasarkan ID kartu dan durasi 420 ms |
| Kembali | Riwayat browser dan posisi kartu aktif dipertahankan saat kembali ke koleksi asal |
| Meter kartu | Digit berubah satu per satu selama 390 ms. Perubahan mengikuti posisi kartu aktif |
| Tempel stiker | Keyframe scale dan rotate dengan overshoot |
| Metal | CSS conic gradient pada lapisan terpisah. Perubahan warna, arah, dan intensitas langsung terlihat |

Kurangi gerak lewat `prefers-reduced-motion`. Pantulan berhenti saat kartu di luar viewport atau halaman disembunyikan. Browser tanpa View Transition tetap memakai tautan server biasa.

Referensi [Apple Motion](https://developer.apple.com/design/human-interface-guidelines/motion.md) dan [MDN View Transition API](https://developer.mozilla.org/en-US/docs/Web/API/View_Transition_API).
