import argparse
import os
import sqlite3
from pathlib import Path


def guess_ext_from_metadata(conn):
    try:
        cur = conn.execute("select value from metadata where name='format' limit 1")
        row = cur.fetchone()
        if row and row[0]:
            fmt = str(row[0]).lower()
            if fmt in ("png", "jpg", "jpeg", "webp"):
                return "jpg" if fmt == "jpeg" else fmt
    except Exception:
        pass
    return "png"


def export_mbtiles(db_path, out_dir, ext=None, tms=True, limit=None):
    conn = sqlite3.connect(db_path)
    conn.row_factory = sqlite3.Row
    ext = ext or guess_ext_from_metadata(conn)

    cur = conn.execute("select count(1) as c from tiles")
    total = cur.fetchone()["c"]
    print(f"Tiles: {total} | ext: {ext} | tms_flip: {tms}")

    sql = "select zoom_level, tile_column, tile_row, tile_data from tiles"
    if limit:
        sql += " limit ?"
        cur = conn.execute(sql, (limit,))
    else:
        cur = conn.execute(sql)

    count = 0
    for row in cur:
        z = row["zoom_level"]
        x = row["tile_column"]
        y = row["tile_row"]
        if tms:
            y = (2 ** z - 1) - y

        tile_path = Path(out_dir) / str(z) / str(x)
        tile_path.mkdir(parents=True, exist_ok=True)
        file_path = tile_path / f"{y}.{ext}"
        with open(file_path, "wb") as f:
            f.write(row["tile_data"])

        count += 1
        if count % 5000 == 0:
            print(f"Exported {count} tiles...")

    conn.close()
    print(f"Done. Exported {count} tiles to {out_dir}")


def export_gpkg(db_path, out_dir, table, ext="png", tms=True, limit=None):
    conn = sqlite3.connect(db_path)
    conn.row_factory = sqlite3.Row

    sql = f"select zoom_level, tile_column, tile_row, tile_data from {table}"
    if limit:
        sql += " limit ?"
        cur = conn.execute(sql, (limit,))
    else:
        cur = conn.execute(sql)

    count = 0
    for row in cur:
        z = row["zoom_level"]
        x = row["tile_column"]
        y = row["tile_row"]
        if tms:
            y = (2 ** z - 1) - y

        tile_path = Path(out_dir) / str(z) / str(x)
        tile_path.mkdir(parents=True, exist_ok=True)
        file_path = tile_path / f"{y}.{ext}"
        with open(file_path, "wb") as f:
            f.write(row["tile_data"])

        count += 1
        if count % 5000 == 0:
            print(f"Exported {count} tiles...")

    conn.close()
    print(f"Done. Exported {count} tiles to {out_dir}")


def main():
    parser = argparse.ArgumentParser(
        description="Export tiles from MBTiles or GeoPackage to XYZ folder structure."
    )
    parser.add_argument("db", help="Path to .mbtiles or .gpkg file")
    parser.add_argument("out", help="Output folder (e.g. public/tiles)")
    parser.add_argument("--format", choices=["mbtiles", "gpkg"], required=True, help="Source format")
    parser.add_argument("--table", help="Tile table name (required for gpkg)")
    parser.add_argument("--ext", help="Output extension (png/jpg/webp)")
    parser.add_argument("--no-tms", action="store_true", help="Disable TMS->XYZ Y flip")
    parser.add_argument("--limit", type=int, help="Limit number of tiles for testing")

    args = parser.parse_args()
    out_dir = Path(args.out)
    out_dir.mkdir(parents=True, exist_ok=True)

    tms = not args.no_tms

    if args.format == "mbtiles":
        export_mbtiles(args.db, out_dir, ext=args.ext, tms=tms, limit=args.limit)
    else:
        if not args.table:
            raise SystemExit("Error: --table is required for GeoPackage.")
        export_gpkg(args.db, out_dir, table=args.table, ext=args.ext or "png", tms=tms, limit=args.limit)


if __name__ == "__main__":
    main()
