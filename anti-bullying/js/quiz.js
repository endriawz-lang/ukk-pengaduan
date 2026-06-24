/* ===== Quiz Data ===== */
var quizData = [
  {
    question: 'Apa yang dimaksud dengan bullying?',
    options: [
      'Bercanda dengan teman sekali saja',
      'Perilaku agresif yang dilakukan berulang kali terhadap orang yang lebih lemah',
      'Perkelahian antar teman sebaya',
      'Kritik yang membangun'
    ],
    correct: 1
  },
  {
    question: 'Manakah yang termasuk contoh cyberbullying?',
    options: [
      'Mengajak teman bermain game online',
      'Mengirim pesan penyemangat',
      'Menyebarkan foto memalukan seseorang di media sosial',
      'Membuat grup belajar online'
    ],
    correct: 2
  },
  {
    question: 'Apa yang sebaiknya dilakukan jika kamu melihat temanmu di-bully?',
    options: [
      'Diam saja dan pura-pura tidak melihat',
      'Ikut mem-bully agar diterima kelompok',
      'Merekam dan menyebarkannya',
      'Melaporkan kepada guru atau orang dewasa yang dipercaya'
    ],
    correct: 3
  },
  {
    question: 'Dampak bullying terhadap korban yang paling umum adalah...',
    options: [
      'Menjadi lebih kuat secara mental',
      'Kecemasan, depresi, dan rendahnya kepercayaan diri',
      'Tidak ada dampak yang signifikan',
      'Hanya luka fisik sementara'
    ],
    correct: 1
  },
  {
    question: 'Mengapa bullying verbal dianggap berbahaya?',
    options: [
      'Karena tidak meninggalkan bekas',
      'Karena hanya bercanda',
      'Karena kata-kata bisa melukai perasaan dan menurunkan harga diri korban',
      'Karena semua orang melakukannya'
    ],
    correct: 2
  },
  {
    question: 'Manakah yang BUKAN termasuk jenis bullying?',
    options: [
      'Bullying fisik',
      'Bullying verbal',
      'Bullying akademis yang positif',
      'Cyberbullying'
    ],
    correct: 2
  },
  {
    question: 'Apa yang dimaksud dengan bullying sosial?',
    options: [
      'Memukul atau menendang seseorang',
      'Mengucilkan seseorang dari kelompok atau menyebarkan gosip',
      'Mengirim pesan ancaman secara online',
      'Mengejek penampilan seseorang'
    ],
    correct: 1
  },
  {
    question: 'Siapa yang bisa menjadi korban bullying?',
    options: [
      'Hanya anak yang lemah secara fisik',
      'Hanya anak yang pendiam',
      'Siapa saja bisa menjadi korban bullying',
      'Hanya anak yang berbeda dari yang lain'
    ],
    correct: 2
  },
  {
    question: 'Apa langkah pertama yang harus dilakukan jika kamu di-bully?',
    options: [
      'Membalas dengan kekerasan',
      'Menyimpannya sendiri dan tidak bercerita kepada siapa pun',
      'Tetap tenang dan ceritakan kepada orang dewasa yang dipercaya',
      'Menghindari sekolah selamanya'
    ],
    correct: 2
  },
  {
    question: 'Mengapa penting untuk tidak menjadi bystander (penonton) saat bullying terjadi?',
    options: [
      'Karena kita bisa ikut dihukum',
      'Karena diam berarti membiarkan bullying terus terjadi',
      'Karena kita harus merekamnya',
      'Tidak penting, itu bukan urusan kita'
    ],
    correct: 1
  }
];

/* ===== Quiz State ===== */
var currentQuestion = 0;
var answers = new Array(quizData.length).fill(-1);

/* ===== DOM Elements ===== */
var quizIntro = document.getElementById('quizIntro');
var quizContent = document.getElementById('quizContent');
var startBtn = document.getElementById('startQuiz');
var prevBtn = document.getElementById('prevBtn');
var nextBtn = document.getElementById('nextBtn');
var questionText = document.getElementById('questionText');
var optionsContainer = document.getElementById('optionsContainer');
var progressFill = document.getElementById('progressFill');
var currentQSpan = document.getElementById('currentQ');
var totalQSpan = document.getElementById('totalQ');

/* ===== Initialize ===== */
if (totalQSpan) {
  totalQSpan.textContent = quizData.length;
}

/* ===== Start Quiz ===== */
if (startBtn) {
  startBtn.addEventListener('click', function () {
    quizIntro.style.display = 'none';
    quizContent.style.display = 'block';
    renderQuestion();
  });
}

/* ===== Render Question ===== */
function renderQuestion() {
  var data = quizData[currentQuestion];
  questionText.textContent = data.question;
  currentQSpan.textContent = currentQuestion + 1;

  var progress = ((currentQuestion + 1) / quizData.length) * 100;
  progressFill.style.width = progress + '%';

  optionsContainer.innerHTML = '';
  data.options.forEach(function (option, index) {
    var div = document.createElement('div');
    div.className = 'quiz-option' + (answers[currentQuestion] === index ? ' selected' : '');
    div.innerHTML =
      '<input type="radio" name="quizOption" value="' + index + '"' +
      (answers[currentQuestion] === index ? ' checked' : '') + '>' +
      '<span class="radio-custom"></span>' +
      '<span>' + option + '</span>';
    div.addEventListener('click', function () {
      selectOption(index);
    });
    optionsContainer.appendChild(div);
  });

  prevBtn.disabled = currentQuestion === 0;

  if (currentQuestion === quizData.length - 1) {
    nextBtn.textContent = 'Lihat Hasil';
  } else {
    nextBtn.textContent = 'Selanjutnya';
  }
}

/* ===== Select Option ===== */
function selectOption(index) {
  answers[currentQuestion] = index;
  document.querySelectorAll('.quiz-option').forEach(function (opt, i) {
    opt.classList.toggle('selected', i === index);
  });
}

/* ===== Navigation ===== */
if (prevBtn) {
  prevBtn.addEventListener('click', function () {
    if (currentQuestion > 0) {
      currentQuestion--;
      renderQuestion();
    }
  });
}

if (nextBtn) {
  nextBtn.addEventListener('click', function () {
    if (answers[currentQuestion] === -1) {
      alert('Silakan pilih jawaban terlebih dahulu.');
      return;
    }

    if (currentQuestion < quizData.length - 1) {
      currentQuestion++;
      renderQuestion();
    } else {
      finishQuiz();
    }
  });
}

/* ===== Finish Quiz ===== */
function finishQuiz() {
  var score = 0;
  for (var i = 0; i < quizData.length; i++) {
    if (answers[i] === quizData[i].correct) {
      score++;
    }
  }

  sessionStorage.setItem('quizScore', score);
  sessionStorage.setItem('quizTotal', quizData.length);
  window.location.href = 'hasil.html';
}
