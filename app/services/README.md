# app/services/

Berisi logika mesin Case-Based Reasoning (`CBREngine.php`): siklus 4R
(*Retrieve, Reuse, Revise, Retain*) dan evaluasi akurasi *Leave-One-Out Cross Validation* (LOOCV).

Aturan arsitektur (`AGENTS.md`):
- Logika CBR berada di `app/services/`, bukan di controller atau view, supaya dapat diuji PHPUnit tanpa antarmuka (`tests/`).
- Ambang batas (`threshold_reuse`, `threshold_revise`, `threshold_duplikat`, `top_k`, `metode_similarity`) dibaca dari tabel `pengaturan`, tidak di-hardcode.
