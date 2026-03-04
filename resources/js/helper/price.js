document.addEventListener('DOMContentLoaded', function () {

    const priceInput = document.getElementById('price');

    if (!priceInput) return;

    // format saat ketik
    priceInput.addEventListener('input', function (e) {

        let value = this.value.replace(/\D/g, '');

        if (value === '') {
            this.value = '';
            return;
        }

        this.value = formatRupiah(value);

    });

    // sebelum submit → hapus titik
    priceInput.closest('form').addEventListener('submit', function () {

        priceInput.value = priceInput.value.replace(/\./g, '');

    });

});


function formatRupiah(angka)
{
    return angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}