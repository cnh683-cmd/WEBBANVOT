<?php include __DIR__ . '/sidebar.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="main-content">

<div class="d-flex justify-content-between align-items-center mb-4">

<h3 class="fw-bold text-dark">
<i class="fas fa-file-import text-primary me-2"></i>
Chi tiết phiếu nhập #<?= $_GET['id'] ?>
</h3>

<a href="index.php?action=phieunhap_list"
class="btn btn-outline-primary btn-sm shadow-sm">

<i class="fas fa-arrow-left me-1"></i>
Danh sách phiếu

</a>

</div>

<div class="card shadow-sm">

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>
<th>Sản phẩm</th>
<th>Số lượng</th>
<th>Đơn giá</th>
<th>Thành tiền</th>
</tr>

</thead>

<tbody>

<?php
$total = 0;

foreach($details as $d):

$thanhtien = $d['SoLuongNhap'] * $d['DonGiaNhap'];
$total += $thanhtien;
?>

<tr>

<td><?= $d['TenSP'] ?></td>

<td><?= $d['SoLuongNhap'] ?></td>

<td><?= number_format($d['DonGiaNhap']) ?> đ</td>

<td class="text-success fw-bold">
<?= number_format($thanhtien) ?> đ
</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

<h4 class="text-end mt-3">

Tổng tiền:
<span class="text-danger fw-bold">
<?= number_format($total) ?> đ
</span>

</h4>

</div>

</div>

</div>