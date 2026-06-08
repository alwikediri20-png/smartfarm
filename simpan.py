#!/usr/bin/env python3
import argparse

try:
    import mysql.connector
    from mysql.connector import Error
except ModuleNotFoundError:
    raise SystemExit(
        "Module mysql.connector tidak ditemukan. Install dengan: pip install mysql-connector-python"
    )

DB_CONFIG = {
    "host": "localhost",
    "user": "root",
    "password": "",
    "database": "smart_farming",
}


def insert_lahan(nama: str, luas: float, umur: int, status: str) -> int:
    """Simpan satu baris data ke tabel lahan."""
    conn = None
    cursor = None

    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        cursor = conn.cursor()
        sql = "INSERT INTO lahan (nama, luas, umur, status) VALUES (%s, %s, %s, %s)"
        cursor.execute(sql, (nama, luas, umur, status))
        conn.commit()
        return cursor.lastrowid
    except Error as exc:
        raise RuntimeError(f"Gagal menyimpan ke database: {exc}")
    finally:
        if cursor is not None:
            cursor.close()
        if conn is not None and conn.is_connected():
            conn.close()


def main() -> None:
    parser = argparse.ArgumentParser(
        description="Simpan data lahan ke database MySQL smart_farming"
    )
    parser.add_argument("--nama", required=True, help="Nama lahan")
    parser.add_argument("--luas", type=float, required=True, help="Luas lahan")
    parser.add_argument("--umur", type=int, required=True, help="Umur lahan")
    parser.add_argument("--status", default="", help="Status lahan")

    args = parser.parse_args()

    try:
        row_id = insert_lahan(args.nama, args.luas, args.umur, args.status)
        print(f"Data berhasil disimpan dengan id={row_id}")
    except RuntimeError as exc:
        print(exc)
        raise SystemExit(1)


if __name__ == "__main__":
    main()
