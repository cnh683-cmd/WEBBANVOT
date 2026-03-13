<?php include __DIR__ . '/sidebar.php'; ?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<div class="main-content">

<h3 class="mb-4 fw-bold text-uppercase">
<i class="fas fa-file-import me-2"></i>Quản lý phiếu nhập
</h3>

<div class="card shadow-sm border-0">

<div class="card-header d-flex justify-content-between align-items-center">

<form method="GET" class="d-flex">

<input type="hidden" name="action" value="phieunhap_list">

<input type="text"
name="search"
class="form-control me-2"
placeholder="Tìm mã phiếu..."
value="<?= $_GET['search'] ?? '' ?>">

<button class="btn btn-primary">
<i class="fas fa-search"></i>
</button>

</form>

<div class="d-flex gap-2">

<a href="index.php?action=stock"
class="btn btn-outline-dark">

<i class="fas fa-warehouse"></i>
Về kho

</a>

<button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addModal">

<i class="fas fa-plus"></i> Thêm phiếu

</button>

</div>

</div>


<div class="card-body p-0">

<table class="table table-hover mb-0 align-middle">

<thead class="table-dark text-center">

<tr>
<th>ID</th>
<th>NCC</th>
<th>Ngày nhập</th>
<th>Tổng tiền</th>
<th>Ghi chú</th>
<th width="160">Hành động</th>
</tr>

</thead>

<tbody>

<?php foreach($phieunhaps as $p): ?>

<tr>

<td>#<?= $p['MaPhieuNhap'] ?></td>

<td><?= $p['MaNCC'] ?></td>

<td><?= $p['NgayNhap'] ?></td>

<td class="text-success fw-bold">
<?= number_format($p['TongTien']) ?> đ
</td>

<td><?= $p['GhiChu'] ?></td>

<td class="text-center">

<a
href="index.php?action=phieunhap_detail&id=<?= $p['MaPhieuNhap'] ?>"
class="btn btn-info btn-sm">

<i class="fas fa-eye"></i>

</a>

<button
class="btn btn-warning btn-sm"
data-bs-toggle="modal"
data-bs-target="#edit<?= $p['MaPhieuNhap'] ?>">

<i class="fas fa-edit"></i>

</button>

<a
href="index.php?action=phieunhap_delete&id=<?= $p['MaPhieuNhap'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Xóa phiếu này?')">

<i class="fas fa-trash"></i>

</a>

</td>

</tr>


<!-- MODAL SỬA PHIẾU -->

<div class="modal fade" id="edit<?= $p['MaPhieuNhap'] ?>">

<div class="modal-dialog">

<form method="POST" action="index.php?action=phieunhap_edit">

<div class="modal-content">

<div class="modal-header">

<h5 class="modal-title">Sửa phiếu nhập</h5>

<button type="button" class="btn-close" data-bs-dismiss="modal"></button>

</div>

<div class="modal-body">

<input type="hidden" name="id" value="<?= $p['MaPhieuNhap'] ?>">

<label>Nhà cung cấp</label>
<input type="number"
name="mancc"
value="<?= $p['MaNCC'] ?>"
class="form-control mb-2"
required>

<label>Sản phẩm</label>
<input type="number"
name="masp"
class="form-control mb-2"
placeholder="Mã sản phẩm">

<label>Số lượng</label>
<input type="number"
name="soluong"
class="form-control mb-2"
placeholder="Số lượng">

<label>Đơn giá nhập</label>
<input type="number"
name="dongia"
class="form-control mb-2"
placeholder="Đơn giá">

<label>Tổng tiền</label>
<input type="number"
name="tongtien"
value="<?= $p['TongTien'] ?>"
class="form-control mb-2">

<label>Ghi chú</label>
<input
type="text"
name="ghichu"
value="<?= $p['GhiChu'] ?>"
class="form-control">

</div>

<div class="modal-footer">

<button class="btn btn-primary">
<i class="fas fa-save"></i> Lưu thay đổi
</button>

</div>

</div>

</form>

</div>

</div>

<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</div>



<!-- MODAL THÊM PHIẾU -->

<div class="modal fade" id="addModal">

<div class="modal-dialog">

<form method="POST" action="index.php?action=phieunhap_add">

<div class="modal-content">

<div class="modal-header">

<h5 class="modal-title">Thêm phiếu nhập</h5>

<button type="button" class="btn-close" data-bs-dismiss="modal"></button>

</div>

<div class="modal-body">

<label>Nhà cung cấp</label>
<input type="number"
name="mancc"
class="form-control mb-2"
placeholder="Mã NCC"
required>

<label>Sản phẩm</label>
<input type="number"
name="masp"
class="form-control mb-2"
placeholder="Mã sản phẩm"
required>

<label>Số lượng</label>
<input type="number"
name="soluong"
id="soluong"
class="form-control mb-2"
placeholder="Số lượng"
required>

<label>Đơn giá nhập</label>
<input type="number"
name="dongia"
id="dongia"
class="form-control mb-2"
placeholder="Đơn giá"
required>

<label>Tổng tiền</label>
<input type="number"
name="tongtien"
id="tongtien"
class="form-control mb-2"
readonly>

<label>Ghi chú</label>
<input
type="text"
name="ghichu"
class="form-control"
placeholder="Ghi chú">

</div>

<div class="modal-footer">

<button class="btn btn-success">
<i class="fas fa-save"></i> Thêm phiếu
</button>

</div>

</div>

</form>

</div>

</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>

function tinhTien(){

let sl = document.getElementById("soluong").value;
let gia = document.getElementById("dongia").value;

document.getElementById("tongtien").value = sl * gia;

}

document.getElementById("soluong").onkeyup = tinhTien;
document.getElementById("dongia").onkeyup = tinhTien;

</script>