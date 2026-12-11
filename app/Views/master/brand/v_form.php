
<form id="form-brand" style="padding-inline: 0px;">

    <?php if ($form_type == 'edit') { ?>
        <input
            type="hidden"
            id="brandid"
            name="brandid"
            value="<?= esc($id) ?>"
        >
    <?php } ?>

    <div class="form-group">
        <label class="required">Nama Brand :</label>
        <input
            type="text"
            class="form-input fs-7"
            id="brandname"
            name="brandname"
            value="<?= ($form_type == 'edit') ? esc($row['brandname']) : '' ?>"
            placeholder="Masukkan nama brand"
            maxlength="100"
            required
        >
    </div>

    <div class="form-group">
        <label>Deskripsi :</label>
        <input
            type="text"
            class="form-input fs-7"
            id="description"
            name="description"
            value="<?= ($form_type == 'edit') ? esc($row['description']) : '' ?>"
            placeholder="Masukkan deskripsi brand"
            maxlength="255"
        >
    </div>

    <input
        type="hidden"
        id="csrf_token_form"
        name="<?= csrf_token() ?>"
        value="<?= csrf_hash() ?>"
    >

    <div class="modal-footer">

        <button
            type="button"
            class="btn btn-warning dflex align-center"
            onclick="return resetForm('form-brand')"
        >
            <i class="bx bx-revision margin-r-2"></i>
            <span class="fw-normal fs-7">Reset</span>
        </button>

        <button
            type="button"
            id="btn-submit-brand"
            class="btn btn-primary dflex align-center"
        >
            <i class="bx bx-check margin-r-2"></i>
            <span class="fw-normal fs-7">
                <?= ($form_type == 'edit') ? 'Update' : 'Save' ?>
            </span>
        </button>

    </div>
</form>

<script>
$(document).ready(function () {

    $('#btn-submit-brand').click(function () {
        $('#form-brand').trigger('submit');
    });

    $('#form-brand').on('submit', function (e) {
        e.preventDefault();

        let form_type = "<?= $form_type ?>";

        let link = "<?= getURL('brand/add') ?>";

        if (form_type == 'edit') {
            link = "<?= getURL('brand/update') ?>";
        }

        let data = new FormData(this);

        $.ajax({
            type: 'post',
            url: link,
            data: data,
            dataType: 'json',
            processData: false,
            contentType: false,

            success: function (response) {

                $("#csrf_token").val(
                    encrypter(response.csrfToken)
                );

                $("#csrf_token_form").val("");

                let notif = 'success';

                if (response.sukses != 1) {
                    notif = 'error';
                }

                showNotif(notif, response.pesan);

                if (response.sukses == 1) {
                    close_modal('modaldetail');
                    tbl.ajax.reload();
                }
            },

            error: function (xhr, ajaxOptions, thrownError) {
                showError(
                    thrownError +
                    ", please contact administrator for further assistance."
                );
            }
        });

        return false;
    });

});
</script>
