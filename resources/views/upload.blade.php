<!DOCTYPE html>
<html>
<head>
    <title>Générateur HTML/CSS</title>
</head>
<body>
    <h2>Uploader une image pour générer du HTML/CSS</h2>

    @if(session('error'))
        <p style="color:red;">{{ session('error') }}</p>
    @endif

    <form action="{{ route('generate') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="image" accept="image/*" required>
        <button type="submit">Générer</button>
    </form>

    @isset($code)
        <h3>Code généré :</h3>
        <pre>{{ $code }}</pre>
    @endisset

<!--  <script>
        const socket = new WebSocket("ws://localhost:8000/generate-code");

        socket.onopen = function () {
            console.log(" Connexion WebSocket établie");
            
        };

        socket.onmessage = function (event) {
            try {
                const data = JSON.parse(event.data);
                console.log(" Message JSON reçu :", data);
                if (data.type === 'status') {
                    alert(`Status: ${data.value}`);
                }
            } catch (e) {
                console.log(" Message texte brut reçu :", event.data);
            }
        };

        socket.onerror = function (error) {
            console.error(" Erreur WebSocket :", error);
        };

        socket.onclose = function () {
            console.log(" Connexion WebSocket fermée");
        };
    </script>-->
</body>
</html>
