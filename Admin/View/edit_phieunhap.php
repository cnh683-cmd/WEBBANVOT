<div class="modal-body">

<input type="hidden" name="maphieu" value="<?= $p['MaPhieuNhap'] ?>">

<div class="row">

<div class="col-md-6">

<label class="form-label">Tên sản phẩm</label>

<input
type="text"
class="form-control"
value="<?= $p['TenSP'] ?>"
readonly>

</div>


<div class="col-md-6">

<label class="form-label">Ngày nhập</label>

<input
type="datetime-local"
name="ngaynhap"
class="form-control"
value="<?= date('Y-m-d\TH:i',strtotime($p['NgayNhap'])) ?>"
required>

</div>


<div class="col-md-6 mt-3">

<label class="form-label">Tồn kho</label>

<input
type="number"
class="form-control"
value="<?= $p['SoLuong'] ?>"
readonly>

</div>


<div class="col-md-6 mt-3">

<label class="form-label">Mã phiếu</label>

<input
type="text"
class="form-control"
value="<?= $p['MaPhieuNhap'] ?>"
readonly>

</div>


<div class="col-md-12 mt-3 text-center">

<label class="form-label d-block">Ảnh sản phẩm</label>

<img
src="public/uploads/<?= $p['HinhAnh'] ?>"
style="width:120px;border-radius:8px;border:2px solid #facc15;padding:5px;">

</div>


<div class="col-md-12 mt-3">

<label class="form-label">Ghi chú</label>

<textarea
name="ghichu"
class="form-control"
rows="3"><?= $p['GhiChu'] ?></textarea>

</div>

</div>

</div>


<div class="modal-footer">

<button
type="button"
class="btn btn-secondary"
data-bs-dismiss="modal">

Hủy

</button>

<button class="btn btn-warning fw-semibold">

<i class="fas fa-save me-1"></i>
Lưu thay đổi

</button>

</div>

</div>

</form>

</div>

</div>