function calculateTotalPrice() {
    // Debugging untuk melihat apakah harga per hari sudah terambil
    var carSelect = document.getElementById('car');
    var selectedCar = carSelect.options[carSelect.selectedIndex];
    var pricePerDay = parseFloat(selectedCar.getAttribute('data-price'));
    console.log("Harga per hari: ", pricePerDay); // Debugging

    // Ambil tanggal mulai dan tanggal selesai
    var startDate = document.getElementById('startDate').value;
    var endDate = document.getElementById('endDate').value;
    console.log("Tanggal mulai: ", startDate);  // Debugging
    console.log("Tanggal selesai: ", endDate);  // Debugging

    if (startDate && endDate && pricePerDay) {
        var start = new Date(startDate);
        var end = new Date(endDate);

        // Hitung selisih hari
        var timeDiff = end - start;
        var days = timeDiff / (1000 * 3600 * 24); // Menghitung jumlah hari
        console.log("Jumlah hari: ", days); // Debugging

        if (days >= 0) {
            var totalPrice = pricePerDay * days;
            document.getElementById('price').textContent = "$" + totalPrice.toLocaleString(); // Hanya menambahkan satu simbol dolar
        } else {
            alert("Tanggal selesai harus lebih besar dari tanggal mulai.");
            document.getElementById('price').textContent = "$0"; // Reset harga total jika tanggal tidak valid
        }
    }        
}
