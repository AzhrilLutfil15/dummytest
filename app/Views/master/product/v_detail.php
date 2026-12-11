<?php
$isActive = in_array(
    strtolower((string) ($row['is_active'] ?? '')),
    ['1', 't', 'true', 'yes', 'on'],
    true
);
?>

<style>
    .product-detail {
        width: 100%;
        max-width: 100%;
        overflow: hidden;
        padding: 10px;
    }

    .product-detail-image {
        text-align: center;
        margin-bottom: 20px;
    }

    .product-detail-image img {
        max-width: 100%;
        width: auto;
        max-height: 180px;
        object-fit: contain;
    }

    .product-detail-table {
        width: 100%;
        table-layout: fixed;
        border-collapse: collapse;
    }

    .product-detail-table th {
        width: 35%;
        background: #f5f7fa;
    }

    .product-detail-table th,
    .product-detail-table td {
        padding: 10px;
        border: 1px solid #dee2e6;
        overflow-wrap: anywhere;
        vertical-align: middle;
    }
</style>

<div class="product-detail">

    <div class="product-detail-image">
        <?php if (!empty($row['filepath'])) { ?>
            <img src="<?= base_url($row['filepath']) ?>"
                alt="Foto Produk">
        <?php } else { ?>
            <p>Gambar tidak tersedia</p>
        <?php } ?>
    </div>

    <table class="product-detail-table">
        <tr>
            <th>Nama Produk</th>
            <td><?= esc($row['productname']) ?></td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td><?= esc($row['category']) ?></td>
        </tr>
        <tr>
            <th>Deskripsi</th>
            <td><?= nl2br(esc($row['description'] ?? '-')) ?></td>
        </tr>
        <tr>
            <th>Harga</th>
            <td><?= esc($row['price']) ?></td>
        </tr>
        <tr>
            <th>Stok</th>
            <td><?= esc($row['stock']) ?></td>
        </tr>
        <tr>
            <th>Satuan</th>
            <td><?= esc($row['unit'] ?? '-') ?></td>
        </tr>
        <tr>
            <th>Volume (ml)</th>
            <td>
                <?= ($row['net_volume_ml'] !== null && $row['net_volume_ml'] !== '')
                    ? esc($row['net_volume_ml']) . ' ml'
                    : '-' ?>
            </td>
        </tr>
        <tr>
            <th>Minimum Stok</th>
            <td><?= esc($row['min_stock'] ?? '-') ?></td>
        </tr>
        <tr>
            <th>Status</th>
            <td>
                <?= $isActive ? 'Active' : 'Inactive' ?>
            </td>
        </tr>
    </table>
</div>