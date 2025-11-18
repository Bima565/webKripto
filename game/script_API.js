    const API_KEY = "AIzaSyCveN55Eb9uHtpAS1fuBpptDUUFXPgZrFY";
    const URL = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent";

    document.getElementById("sendBtn").addEventListener("click", async () => {
      const prompt = document.getElementById("prompt").value;
      const resultBox = document.getElementById("result");
      resultBox.textContent = "⏳ Memproses...";

      try {
        const res = await fetch(URL, {
          method: "POST",
          headers: {
            "Content-Type": "application/json",
            "x-goog-api-key": API_KEY
          },
          body: JSON.stringify({
            contents: [{ parts: [{ text: prompt }] }]
          })
        });

        const data = await res.json();

        // Tampilkan hasil
        const text = data?.candidates?.[0]?.content?.parts?.[0]?.text || "❌ Tidak ada respons dari Gemini";
        resultBox.textContent = text;
      } catch (err) {
        resultBox.textContent = "⚠️ Terjadi error: " + err.message;
      }
    });