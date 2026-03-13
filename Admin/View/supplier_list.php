<?php include __DIR__ . '/sidebar.php'; ?>

<!DOCTYPE html>
<html lang="vi">
<head>
<title>Nhà cung cấp</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>

<body>

<div class="main-content">

<h3 class="mb-4 fw-bold text-uppercase">
<i class="fas fa-truck me-2"></i>Danh sách Nhà cung cấp
</h3>


<div class="d-flex justify-content-between mb-3">

<!-- TÌM KIẾM -->
<form method="GET" action="index.php" class="d-flex">

<input type="hidden" name="action" value="supplier">

<input type="text"
name="keyword"
class="form-control me-2"
placeholder="Tìm nhà cung cấp..."
value="<?= $_GET['keyword'] ?? '' ?>">

<button class="btn btn-primary">
<i class="fas fa-search"></i> Tìm
</button>

</form>


<button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#supplierModal">
<i class="fas fa-plus"></i> Thêm nhà cung cấp
</button>

</div>



<div class="card shadow-sm border-0">

<div class="card-body p-0">

<table class="table table-hover mb-0 align-middle">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Tên Nhà Cung Cấp</th>
<th>Điện thoại</th>
<th>Địa chỉ</th>
<th>Email</th>
<th>Hành động</th>
</tr>

</thead>

<tbody>

<?php while($row = $suppliers->fetch()): ?>

<tr>

<td>#<?= $row['MaNCC'] ?></td>

<td class="fw-bold text-primary">
<?= $row['TenNCC'] ?>
</td>

<td>
<i class="fas fa-phone-alt me-2 text-muted"></i>
<?= $row['SoDienThoai'] ?>
</td>

<td>
<i class="fas fa-map-marker-alt me-2 text-muted"></i>
<?= $row['DiaChi'] ?>
</td>

<td>
<i class="fas fa-envelope me-2 text-muted"></i>
<?= $row['Email'] ?>
</td>

<td>

<button
class="btn btn-warning btn-sm"
data-bs-toggle="modal"
data-bs-target="#supplierModal"
onclick="editSupplier(
'<?= $row['MaNCC'] ?>',
'<?= $row['TenNCC'] ?>',
'<?= $row['SoDienThoai'] ?>',
'<?= $row['DiaChi'] ?>',
'<?= $row['Email'] ?>'
)">
<i class="fas fa-edit"></i>
</button>

<a
href="index.php?action=supplier_delete&id=<?= $row['MaNCC'] ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Xóa nhà cung cấp này?')">
<i class="fas fa-trash"></i>
</a>

</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

</div>

</div>


<!-- MODAL -->
<div class="modal fade" id="supplierModal">

<div class="modal-dialog">

<form method="POST" action="index.php?action=supplier_add" id="supplierForm">

<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title">Nhà cung cấp</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>


<div class="modal-body">

<input type="hidden" name="mancc" id="mancc">

<div class="mb-3">
<label>Tên nhà cung cấp</label>
<input type="text" name="ten" id="ten" class="form-control" required>
</div>

<div class="mb-3">
<label>Số điện thoại</label>
<input type="text" name="sdt" id="sdt" class="form-control">
</div>

<div class="mb-3">
<label>Địa chỉ</label>
<input type="text" name="diachi" id="diachi" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" id="email" class="form-control">
</div>

</div>


<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
<button type="submit" class="btn btn-success">Lưu</button>
</div>

</div>

</form>

</div>

</div>


<script>

function editSupplier(id,ten,sdt,diachi,email){

document.getElementById("mancc").value=id;
document.getElementById("ten").value=ten;
document.getElementById("sdt").value=sdt;
document.getElementById("diachi").value=diachi;
document.getElementById("email").value=email;

document.getElementById("supplierForm").action="index.php?action=supplier_edit";

}

</script>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>