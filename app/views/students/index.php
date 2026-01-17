<h2>Danh sách sinh viên</h2>

<div style="margin-bottom:12px;">
    <label>Tìm kiếm</label>
    <input type="text" id="txtSearch" placeholder="Tìm theo tên hoặc email" style="width:300px; padding:6px;">
</div>

<form id="studentForm">
    <input type="hidden" name="id" id="id">

    <div>
        <label>Mã SV</label>
        <input type="text" name="code" id="code">
        <small class="error" id="err_code"></small>
    </div>

    <div>
        <label>Họ tên</label>
        <input type="text" name="full_name" id="full_name">
        <small class="error" id="err_full_name"></small>
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email" id="email">
        <small class="error" id="err_email"></small>
    </div>

    <div>
        <label>Ngày sinh</label>
        <input type="date" name="dob" id="dob">
    </div>

    <button type="submit" id="btnSave">Lưu</button>
</form>

<table>
    <thead>
        <tr>
            <th>STT</th>
            <th>Mã SV</th>
            <th>Họ tên</th>
            <th>Email</th>
            <th>Ngày sinh</th>
            <th>Thao tác</th>
        </tr>
    </thead>
    <tbody id="tbody"></tbody>
</table>
