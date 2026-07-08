<!doctype html>
<html lang="id"><head><meta charset="utf-8"><title><?= esc($transaction['invoice_number']) ?></title>
<style>body{font-family:Arial,sans-serif;color:#111;max-width:700px;margin:30px auto;padding:20px}h1{text-align:center}table{width:100%;border-collapse:collapse}th,td{padding:8px;border-bottom:1px solid #aaa;text-align:left}.right{text-align:right}.summary{margin:20px 0 0 auto;width:320px}.summary p{display:flex;justify-content:space-between}.actions{text-align:center;margin-top:24px}@media print{.actions{display:none}body{margin:0}}</style></head>
<body>
<h1>TriScript</h1><p style="text-align:center">Struk Belanja</p>
<p><strong><?= esc($transaction['invoice_number']) ?></strong><br><?= date('d/m/Y H:i', strtotime($transaction['created_at'])) ?><br><?= esc($transaction['customer_name']) ?></p>
<table><thead><tr><th>Produk</th><th>Qty</th><th class="right">Harga</th><th class="right">Subtotal</th></tr></thead><tbody>
<?php foreach ($transaction['details'] as $item): ?><tr><td><?= esc($item['product_name']) ?></td><td><?= $item['quantity'] ?></td><td class="right"><?= number_format($item['price'], 0, ',', '.') ?></td><td class="right"><?= number_format($item['subtotal'], 0, ',', '.') ?></td></tr><?php endforeach; ?>
</tbody></table>
<div class="summary"><p><strong>Total</strong><strong>Rp <?= number_format($transaction['total'], 0, ',', '.') ?></strong></p><p><span>Bayar</span><span>Rp <?= number_format($transaction['payment'], 0, ',', '.') ?></span></p><p><span>Kembalian</span><span>Rp <?= number_format($transaction['change_money'], 0, ',', '.') ?></span></p></div>
<p style="text-align:center;margin-top:40px">Terima kasih telah berbelanja.</p>
<div class="actions"><button onclick="window.print()">Cetak / Simpan PDF</button></div>
</body></html>
