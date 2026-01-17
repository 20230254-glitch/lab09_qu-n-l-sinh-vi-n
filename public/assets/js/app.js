function loadData(q = '') {
    const url = `index.php?c=student&a=api&action=list${q ? '&q=' + encodeURIComponent(q) : ''}`;
    $.get(url, function (res) {
        let html = '';

        if (!res.data || res.data.length === 0) {
            html = '<tr><td colspan="6">Chưa có dữ liệu</td></tr>';
            $('#tbody').html(html);
            return;
        }

        res.data.forEach((s, i) => {
            html += `
                <tr>
                    <td>${i + 1}</td>
                    <td>${s.code}</td>
                    <td>${s.full_name}</td>
                    <td>${s.email}</td>
                    <td>${s.dob ?? ''}</td>
                    <td>
                        <button class="btn-edit" data-id='${JSON.stringify(s)}'>Sửa</button>
                        <button class="btn-del" data-id="${s.id}">Xóa</button>
                    </td>
                </tr>`;
        });

        $('#tbody').html(html);
    }, 'json');
}

/* ========== SUBMIT FORM (CREATE + UPDATE) ========== */
$('#studentForm').on('submit', function (e) {
    e.preventDefault();

    $('.error').text('');

    let action = $('#id').val() ? 'update' : 'create';

    $.ajax({
        url: `index.php?c=student&a=api&action=${action}`,
        method: 'POST',
        data: $(this).serialize(),
        dataType: 'json',
        success: function (res) {

            if (!res.success) {
                if (res.errors) {
                    if (res.errors.code) $('#err_code').text(res.errors.code);
                    if (res.errors.full_name) $('#err_full_name').text(res.errors.full_name);
                    if (res.errors.email) $('#err_email').text(res.errors.email);
                } else if (res.message) {
                    alert(res.message);
                }
                return;
            }

            // Thành công
            $('#studentForm')[0].reset();
            $('#id').val('');
            loadData();
        }
    });
});


/* ========== EDIT ========== */
$(document).on('click', '.btn-edit', function () {
    let s = $(this).data('id');

    $('#id').val(s.id);
    $('#code').val(s.code);
    $('#full_name').val(s.full_name);
    $('#email').val(s.email);
    $('#dob').val(s.dob);
});

/* ========== DELETE ========== */
$(document).on('click', '.btn-del', function () {
    let id = $(this).data('id');

    if (!confirm('Bạn có chắc muốn xóa?')) return;

    $.post(
        'index.php?c=student&a=api&action=delete',
        { id: id },
        function (res) {
            if (res.success) {
                loadData();
            } else {
                alert(res.message);
            }
        },
        'json'
    );
});

/* ========== SEARCH (AJAX, debounced) ========== */
let searchTimer = null;
$(document).on('input', '#txtSearch', function () {
    clearTimeout(searchTimer);
    const q = $(this).val();
    searchTimer = setTimeout(function () {
        loadData(q);
    }, 300);
});

/* ========== INIT ========== */
loadData();
