/* ===== Load Quiz Results ===== */
document.addEventListener('DOMContentLoaded', function () {
  var score = parseInt(sessionStorage.getItem('quizScore'));
  var total = parseInt(sessionStorage.getItem('quizTotal'));

  var resultIcon = document.getElementById('resultIcon');
  var resultScore = document.getElementById('resultScore');
  var resultLabel = document.getElementById('resultLabel');
  var resultDesc = document.getElementById('resultDesc');
  var tipsList = document.getElementById('tipsList');

  if (isNaN(score) || isNaN(total)) {
    resultScore.textContent = '?';
    resultLabel.textContent = 'Belum Ada Hasil';
    resultDesc.textContent = 'Kamu belum mengerjakan quiz. Silakan kerjakan quiz terlebih dahulu.';
    resultIcon.className = 'result-icon warning';
    resultIcon.innerHTML = '&#128533;';
    document.getElementById('resultTips').style.display = 'none';
    return;
  }

  resultScore.textContent = score + '/' + total;

  var percentage = (score / total) * 100;

  if (percentage >= 80) {
    resultIcon.className = 'result-icon good';
    resultIcon.innerHTML = '&#127942;';
    resultLabel.textContent = 'Luar Biasa!';
    resultDesc.textContent = 'Kamu memiliki pemahaman yang sangat baik tentang bullying. Terus sebarkan pengetahuanmu dan jadilah agen perubahan di lingkunganmu!';
    tipsList.innerHTML =
      '<li>Bagikan pengetahuanmu kepada teman-teman</li>' +
      '<li>Jadilah pendamping bagi korban bullying di sekitarmu</li>' +
      '<li>Bantu kampanyekan anti bullying di sekolah atau komunitasmu</li>' +
      '<li>Terus update informasi tentang pencegahan bullying</li>';
  } else if (percentage >= 60) {
    resultIcon.className = 'result-icon warning';
    resultIcon.innerHTML = '&#128170;';
    resultLabel.textContent = 'Cukup Baik!';
    resultDesc.textContent = 'Kamu sudah memiliki pemahaman dasar tentang bullying, tapi masih ada ruang untuk belajar lebih banyak. Terus tingkatkan pemahamanmu!';
    tipsList.innerHTML =
      '<li>Baca lebih banyak tentang jenis-jenis bullying</li>' +
      '<li>Pelajari cara mengenali tanda-tanda bullying</li>' +
      '<li>Ketahui langkah-langkah yang harus diambil saat melihat bullying</li>' +
      '<li>Kunjungi halaman Tentang kami untuk informasi lebih lanjut</li>';
  } else if (percentage >= 40) {
    resultIcon.className = 'result-icon warning';
    resultIcon.innerHTML = '&#128214;';
    resultLabel.textContent = 'Perlu Belajar Lagi';
    resultDesc.textContent = 'Pemahamanmu tentang bullying masih perlu ditingkatkan. Jangan khawatir, kamu bisa belajar lebih banyak melalui website kami.';
    tipsList.innerHTML =
      '<li>Mulai dari halaman Tentang untuk memahami dasar-dasar bullying</li>' +
      '<li>Baca cerita-cerita pengalaman di halaman Cerita</li>' +
      '<li>Pelajari perbedaan antara bercanda dan bullying</li>' +
      '<li>Diskusikan topik ini dengan guru atau orang tua</li>';
  } else {
    resultIcon.className = 'result-icon danger';
    resultIcon.innerHTML = '&#128680;';
    resultLabel.textContent = 'Perlu Perhatian Khusus';
    resultDesc.textContent = 'Sepertinya kamu belum banyak mengetahui tentang bullying. Sangat penting untuk mempelajari topik ini agar kamu bisa melindungi diri sendiri dan orang lain.';
    tipsList.innerHTML =
      '<li>Luangkan waktu untuk membaca semua materi di website ini</li>' +
      '<li>Bicarakan dengan guru BK tentang program anti bullying di sekolah</li>' +
      '<li>Tanyakan kepada orang tua tentang bullying dan cara menghadapinya</li>' +
      '<li>Ikuti quiz lagi setelah membaca materi untuk menguji pemahamanmu</li>' +
      '<li>Kunjungi halaman Bantuan jika kamu membutuhkan dukungan</li>';
  }
});
