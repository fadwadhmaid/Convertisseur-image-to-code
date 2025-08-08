<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Test WebSocket</title>
</head>
<body>
    <h1>Connexion WebSocket FastAPI</h1>
    <pre id="result" style="white-space: pre-wrap; background-color: #f4f4f4; padding: 10px;"></pre>

    <script>
       const socket = new WebSocket('ws://127.0.0.1:8000/generate-code'); // plutôt que localhost

socket.onopen = function () {
  console.log("✅ Connexion WebSocket établie");
  socket.send(JSON.stringify({
  generatedCodeConfig: "react",     // ou une autre valeur valide de Stack
  inputMode: "image",               // ou "text", selon le cas
  generationType: "create",         // optionnel mais recommandé
  isImageGenerationEnabled: true    // optionnel
}));
};

socket.onmessage = function (event) {
  console.log("📩 Message reçu :", event.data);
};

socket.onerror = function (event) {
  console.error("❌ Erreur WebSocket :", event);
};

socket.onclose = function () {
  console.warn("🔌 Connexion WebSocket fermée");
};

    </script>
</body>
</html>
