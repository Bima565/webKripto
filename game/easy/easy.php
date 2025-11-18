<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "game_kripto");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Level Easy - Caesar Cipher Game</title>
  <link rel="stylesheet" href="style_easy.css">
</head>
<body>
  <div class="container">
    <h1>Level Easy - Caesar Cipher</h1>
    <p>Selamat datang, <b><?= htmlspecialchars($_SESSION['username']); ?></b>!</p>

    <div id="questionBox">
      <p id="questionText">🔄 Mengambil soal dari Gemini...</p>
    </div>

    <input type="text" id="answer" placeholder="Ketik jawabanmu di sini...">
    <button id="submitBtn">Kirim Jawaban</button>

    <p id="hint" class="hint"></p>
    <p id="timer">Waktu: 180 detik</p>

    <div id="result"></div>

    <button id="nextBtn" style="display:none;">Soal Berikutnya ➡️</button>
  </div>

  <script src="../script_API.js"></script>
  <script>
    const username = "<?= $_SESSION['username']; ?>";

    const questionText = document.getElementById("questionText");
    const hintBox = document.getElementById("hint");
    const timerDisplay = document.getElementById("timer");
    const submitBtn = document.getElementById("submitBtn");
    const nextBtn = document.getElementById("nextBtn");
    const resultBox = document.getElementById("result");
    const answerInput = document.getElementById("answer");

    let questions = [];
    let currentQuestion = 0;
    let countdown;
    let timeLeft = 180;

    async function loadQuestions() {
      questionText.textContent = "🔄 Meminta Gemini membuat soal...";
      try {
        const res = await fetch(URL, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "x-goog-api-key": API_KEY
          },
          body: JSON.stringify({
            contents: [{
              parts: [{
                text: "Buatkan 5 soal Caesar Cipher level mudah dalam format JSON seperti ini: [{soal:'Teks terenkripsi', shift:3, jawaban:'hasil deskripsi', hint:'petunjuk singkat'}]."
              }]
            }]
          })
        });

        const data = await res.json();
        const text = data?.candidates?.[0]?.content?.parts?.[0]?.text;
        let jsonText = text;

        // Hapus teks sebelum tanda [
        jsonText = jsonText.substring(jsonText.indexOf("["));

        // Hapus teks setelah tanda ]
        jsonText = jsonText.substring(0, jsonText.lastIndexOf("]") + 1);

        try {
        questions = JSON.parse(jsonText);
        showQuestion();
        } catch (e) {
        questionText.textContent = "⚠️ Gagal memuat soal (format JSON tidak valid).";
        console.error("Respons Gemini:", text);
        }


        showQuestion();
      } catch (err) {
        questionText.textContent = "⚠️ Gagal memuat soal: " + err.message;
      }
    }

    function showQuestion() {
      if (currentQuestion >= questions.length) {
        questionText.textContent = "🎉 Semua soal selesai! Kamu hebat!";
        submitBtn.style.display = "none";
        answerInput.style.display = "none";
        timerDisplay.style.display = "none";
        hintBox.style.display = "none";
        nextBtn.style.display = "none";
        resultBox.innerHTML = "✅ Level Easy selesai!<br>Menyimpan progres...";
        saveProgress();
        return;
      }

      const q = questions[currentQuestion];
      questionText.textContent = `Soal ${currentQuestion + 1}: ${q.soal}`;
      hintBox.textContent = "";
      resultBox.textContent = "";
      answerInput.value = "";
      nextBtn.style.display = "none";

      timeLeft = 180;
      startTimer(q.hint);
    }

    function startTimer(hint) {
      clearInterval(countdown);
      countdown = setInterval(() => {
        timeLeft--;
        timerDisplay.textContent = `Waktu: ${timeLeft} detik`;
        if (timeLeft === 60) hintBox.textContent = "⏳ Masih lama ya? Coba pikirkan pola pergeseran huruf!";
        if (timeLeft === 0) {
          clearInterval(countdown);
          hintBox.textContent = "💡 Hint: " + hint;
        }
      }, 1000);
    }

    submitBtn.addEventListener("click", () => {
      const userAnswer = answerInput.value.trim().toLowerCase();
      const correctAnswer = questions[currentQuestion].jawaban.toLowerCase();

      if (userAnswer === correctAnswer) {
        resultBox.textContent = "✅ Benar! Kamu hebat!";
        nextBtn.style.display = "inline-block";
        clearInterval(countdown);
      } else {
        resultBox.textContent = "❌ Salah, coba lagi!";
      }
    });

    nextBtn.addEventListener("click", () => {
      currentQuestion++;
      showQuestion();
    });

    async function saveProgress() {
      try {
        await fetch("../save_progress.php", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify({ username, level: "easy" })
        });
        resultBox.innerHTML += "<br>💾 Progres tersimpan!";
      } catch (err) {
        resultBox.innerHTML += "<br>⚠️ Gagal menyimpan progres: " + err.message;
      }
    }

    loadQuestions();
  </script>
</body>
</html>
