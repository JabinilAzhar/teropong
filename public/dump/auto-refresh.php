<style>
    /* Gaya untuk menampilkan timer di pojok kanan bawah */
    #countdown {
        position: fixed;
        bottom: 10px;
        right: 10px;
        background-color: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 10px;
        border-radius: 5px;
        font-family: Arial, sans-serif;
        font-size: 16px;
        z-index: 1000;
    }
</style>
<script>
    let countdownTime = 5; // Waktu hitung mundur dalam detik

    function startCountdown() {
        let countdownElement = document.getElementById('countdown');

        // Update hitung mundur setiap detik
        let countdownInterval = setInterval(function() {
            countdownElement.innerHTML = "Halaman akan refresh dalam: " + countdownTime + " detik";
            countdownTime--;

            // Jika waktu habis, refresh halaman
            if (countdownTime < 0) {
                clearInterval(countdownInterval); // Hentikan timer
                location.reload(); // Refresh halaman
            }
        }, 1000); // Ubah setiap detik (1000 ms = 1 detik)
    }

    window.onload = function() {
        startCountdown(); // Mulai hitung mundur saat halaman dimuat
    }
</script>