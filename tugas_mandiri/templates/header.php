<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Admin Panel</title>
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: Arial, sans-serif;
    background: #f0f2f5;
    display: flex;
    min-height: 100vh;
}

/* ===== SIDEBAR ===== */
.sidebar {
    width: 210px;
    background: #2c3e50;
    color: white;
    min-height: 100vh;
    flex-shrink: 0;
}
.sidebar-header {
    padding: 20px 16px 14px;
    background: #1a252f;
    border-bottom: 1px solid #34495e;
}
.sidebar-header h2 { font-size: 17px; color: #1abc9c; }
.sidebar-header p  { font-size: 12px; color: #aaa; margin-top: 3px; }
.sidebar a {
    display: block;
    padding: 11px 16px;
    color: #ccc;
    text-decoration: none;
    font-size: 14px;
    transition: background 0.2s, color 0.2s;
    border-left: 3px solid transparent;
}
.sidebar a:hover   { background: #34495e; color: white; }
.sidebar a.active  { background: #1abc9c22; color: #1abc9c; border-left: 3px solid #1abc9c; }
.sidebar-section   { padding: 10px 16px 4px; font-size: 11px; color: #666; text-transform: uppercase; letter-spacing: 1px; }
.sidebar hr        { border: none; border-top: 1px solid #34495e; margin: 8px 0; }
.sidebar a.logout  { color: #e74c3c; }
.sidebar a.logout:hover { background: #e74c3c22; color: #e74c3c; }

/* ===== MAIN AREA ===== */
.main {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}
.content { flex: 1; padding: 24px; }

/* ===== CARD ===== */
.card {
    background: white;
    border-radius: 10px;
    padding: 22px 24px;
    box-shadow: 0 1px 6px rgba(0,0,0,0.07);
    margin-bottom: 20px;
}
.card h3 {
    font-size: 17px;
    color: #2c3e50;
    margin-bottom: 16px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f0f2f5;
}

/* ===== TABLE ===== */
table { width: 100%; border-collapse: collapse; font-size: 14px; }
th { background: #f8f9fa; color: #555; padding: 10px 12px; text-align: left; font-weight: bold; border-bottom: 2px solid #e9ecef; }
td { padding: 10px 12px; border-bottom: 1px solid #f0f2f5; color: #333; vertical-align: middle; }
tr:hover td { background: #fafbfc; }

/* ===== BADGE LEVEL ===== */
.badge {
    display: inline-block;
    padding: 2px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: bold;
}
.badge-admin { background: #d5f0e8; color: #0f6e56; }
.badge-user  { background: #dce8fc; color: #185fa5; }

/* ===== TOMBOL ===== */
.btn {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 6px;
    font-size: 13px;
    text-decoration: none;
    cursor: pointer;
    border: none;
    transition: opacity 0.2s;
}
.btn:hover { opacity: 0.85; }
.btn-primary { background: #1abc9c; color: white; }
.btn-info    { background: #3498db; color: white; }
.btn-warning { background: #f39c12; color: white; }
.btn-danger  { background: #e74c3c; color: white; }
.btn-sm { padding: 4px 10px; font-size: 12px; }

/* ===== FORM ===== */
.form-group { margin-bottom: 14px; }
.form-group label { display: block; font-size: 13px; color: #555; margin-bottom: 5px; font-weight: bold; }
.form-group input[type="text"],
.form-group input[type="password"],
.form-group textarea,
.form-group select {
    width: 100%; padding: 9px 11px;
    border: 1px solid #ddd; border-radius: 6px;
    font-size: 14px; outline: none;
    transition: border 0.2s;
    font-family: Arial, sans-serif;
}
.form-group input:focus,
.form-group textarea:focus { border-color: #1abc9c; }
.form-group textarea { resize: vertical; min-height: 90px; }

/* ===== ALERT ===== */
.alert { padding: 10px 14px; border-radius: 7px; font-size: 13px; margin-bottom: 16px; }
.alert-success { background: #d5f0e8; color: #0f6e56; }
.alert-danger   { background: #fdecea; color: #c0392b; }

/* ===== STAT CARDS ===== */
.stats { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 20px; }
.stat-card {
    flex: 1; min-width: 140px;
    background: white;
    border-radius: 10px;
    padding: 18px 20px;
    box-shadow: 0 1px 6px rgba(0,0,0,0.07);
    border-left: 4px solid #1abc9c;
}
.stat-card .num { font-size: 28px; font-weight: bold; color: #2c3e50; }
.stat-card .lbl { font-size: 13px; color: #888; margin-top: 4px; }
.stat-card.blue  { border-left-color: #3498db; }
.stat-card.green { border-left-color: #1abc9c; }
.stat-card.red   { border-left-color: #e74c3c; }

/* ===== MODAL DETAIL ===== */
.detail-box { background: #f8f9fa; border-radius: 8px; padding: 14px 16px; font-size: 14px; }
.detail-box .row { display: flex; gap: 10px; margin-bottom: 10px; }
.detail-box .lbl { color: #888; min-width: 100px; }
.detail-box .val { color: #333; }
</style>
</head>
<body>
