CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nama TEXT NOT NULL,
    username TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    role TEXT CHECK(role IN ('admin','dokter','resepsionis')) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pasien (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    no_rm TEXT UNIQUE NOT NULL,
    nama TEXT NOT NULL,
    tanggal_lahir DATE,
    jenis_kelamin TEXT CHECK(jenis_kelamin IN ('L','P')),
    alamat TEXT,
    no_hp TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS jadwal_dokter (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    dokter_id INTEGER NOT NULL,
    hari TEXT NOT NULL,
    jam_mulai TIME NOT NULL,
    jam_selesai TIME NOT NULL,
    FOREIGN KEY (dokter_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS rekam_medis (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pasien_id INTEGER NOT NULL,
    dokter_id INTEGER NOT NULL,
    tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
    keluhan TEXT,
    diagnosa TEXT,
    catatan TEXT,
    FOREIGN KEY (pasien_id) REFERENCES pasien(id),
    FOREIGN KEY (dokter_id) REFERENCES users(id)
);

CREATE TABLE IF NOT EXISTS obat (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nama TEXT NOT NULL,
    satuan TEXT NOT NULL,
    stok INTEGER DEFAULT 0,
    harga INTEGER DEFAULT 0
);

CREATE TABLE IF NOT EXISTS resep (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    rekam_medis_id INTEGER NOT NULL,
    obat_id INTEGER NOT NULL,
    jumlah INTEGER NOT NULL,
    aturan_pakai TEXT,
    FOREIGN KEY (rekam_medis_id) REFERENCES rekam_medis(id),
    FOREIGN KEY (obat_id) REFERENCES obat(id)
);