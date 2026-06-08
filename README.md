# SmartFarming Tebu

A simple PHP CRUD app with Bootstrap and Chart.js for managing sugarcane farming plots.

## Setup
1. Place project in `htdocs/smartfarm`
2. Create MySQL database `smart_farming`
3. Create table `lahan` with columns: `id`, `nama`, `luas`, `umur`, `status`
4. Use XAMPP and open `http://localhost/smartfarm/`

## Notes
- `koneksi.php` connects to MySQL.
- `index.php` displays form, table, chart, summary cards, filter/search, flash alerts, and export CSV.
- `simpan.php`, `update.php`, `hapus.php` use prepared statements and session flash messages.
