<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Control de Asistencia</title>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy:   #0f1f3d;
            --navy2:  #162b52;
            --gold:   #c9a84c;
            --gold2:  #e8c97a;
            --cream:  #f5f2ec;
            --muted:  #8a95a3;
            --border: rgba(201,168,76,0.25);
            --success-bg: #eaf5ee;
            --success-fg: #1a5c32;
            --error-bg:   #fdecea;
            --error-fg:   #7a1a1a;
            --neutro-bg:  #eef0f3;
            --neutro-fg:  #3a3f4a;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--cream);
            color: var(--navy);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ── HEADER ── */
        header {
            background: var(--navy);
            border-bottom: 2px solid var(--gold);
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 72px;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .brand-icon {
            width: 38px;
            height: 38px;
            background: var(--gold);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
        }

        .brand-name {
            font-family: 'DM Serif Display', serif;
            color: #fff;
            font-size: 15px;
            letter-spacing: 0.03em;
            line-height: 1;
        }

        .brand-sub {
            color: var(--gold);
            font-size: 10px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            font-weight: 500;
            margin-top: 3px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .date-badge {
            color: var(--muted);
            font-size: 12px;
            letter-spacing: 0.05em;
        }

        .btn-nuevo {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--gold);
            padding: 8px 18px;
            border-radius: 4px;
            font-size: 12px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
            cursor: pointer;
        }

        .btn-nuevo:hover {
            background: var(--gold);
            color: var(--navy);
        }

        /* ── MAIN ── */
        main {
            flex: 1;
            padding: 48px 40px;
            max-width: 1100px;
            margin: 0 auto;
            width: 100%;
        }

        /* ── PAGE TITLE ── */
        .page-title {
            margin-bottom: 36px;
            padding-bottom: 24px;
            border-bottom: 1px solid rgba(15,31,61,0.1);
        }

        .page-title h1 {
            font-family: 'DM Serif Display', serif;
            font-size: 30px;
            color: var(--navy);
            font-weight: 400;
        }

        .page-title p {
            color: var(--muted);
            font-size: 14px;
            margin-top: 6px;
        }

        /* ── STATUS BAR ── */
        #resultado {
            padding: 14px 20px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 32px;
            border-left: 4px solid transparent;
            transition: all 0.3s;
            letter-spacing: 0.01em;
        }

        .neutro  { background: var(--neutro-bg); color: var(--neutro-fg); border-color: var(--muted); }
        .success { background: var(--success-bg); color: var(--success-fg); border-color: #2d8a50; }
        .error   { background: var(--error-bg);   color: var(--error-fg);   border-color: #c0392b; }

        /* ── GRID ── */
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
            margin-bottom: 32px;
        }

        @media (max-width: 700px) {
            .grid { grid-template-columns: 1fr; }
            main { padding: 28px 20px; }
            header { padding: 0 20px; }
        }

        /* ── CARDS ── */
        .card {
            background: #fff;
            border: 1px solid rgba(15,31,61,0.08);
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(15,31,61,0.06);
        }

        .card-header {
            background: var(--navy);
            padding: 16px 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-header span {
            font-size: 16px;
        }

        .card-header h3 {
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        .card-body {
            padding: 24px 22px;
        }

        .card-desc {
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 18px;
            line-height: 1.6;
        }

        /* ── QR READER ── */
        #reader {
            width: 100%;
            border-radius: 4px;
            overflow: hidden;
        }

        /* ── MANUAL FORM ── */
        .input-group {
            display: flex;
            gap: 10px;
            align-items: stretch;
        }

        .input-field {
            flex: 1;
            padding: 11px 14px;
            border: 1px solid rgba(15,31,61,0.15);
            border-radius: 4px;
            font-size: 14px;
            font-family: 'DM Sans', sans-serif;
            color: var(--navy);
            background: var(--cream);
            outline: none;
            transition: border-color 0.2s;
        }

        .input-field:focus {
            border-color: var(--gold);
        }

        .input-field::placeholder { color: var(--muted); }

        .btn-submit {
            padding: 11px 20px;
            background: var(--navy);
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            letter-spacing: 0.06em;
            cursor: pointer;
            transition: background 0.2s;
            white-space: nowrap;
        }

        .btn-submit:hover { background: var(--navy2); }

        /* ── DIVIDER ── */
        .divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 20px 0;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(15,31,61,0.08);
        }

        .divider span {
            font-size: 11px;
            color: var(--muted);
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        /* ── REPORT BUTTON ── */
        .btn-reporte {
            width: 100%;
            padding: 16px;
            background: var(--gold);
            color: var(--navy);
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-family: 'DM Sans', sans-serif;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            transition: background 0.2s, transform 0.1s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-reporte:hover { background: var(--gold2); }
        .btn-reporte:active { transform: scale(0.99); }

        /* ── FOOTER ── */
        footer {
            text-align: center;
            padding: 20px;
            font-size: 11px;
            color: var(--muted);
            border-top: 1px solid rgba(15,31,61,0.08);
            letter-spacing: 0.05em;
        }
    </style>
</head>
<body>

<header>
    <div class="brand">
        <div class="brand-icon">📋</div>
        <div class="brand-text">
            <span class="brand-name">Sistema de Asistencia</span>
            <span class="brand-sub">Control Académico</span>
        </div>
    </div>
    <div class="header-right">
        <span class="date-badge" id="fecha-hoy"></span>
        <a href="nuevo_estudiante.html" class="btn-nuevo">➕ Nuevo Estudiante</a>
    </div>
</header>

<main>
    <div class="page-title">
        <h1>Registro de Asistencia</h1>
        <p>Escanee el código QR del estudiante o ingrese la matrícula manualmente para registrar su asistencia.</p>
    </div>

    <div id="resultado" class="neutro">Esperando registro...</div>

    <div class="grid">

        <div class="card">
            <div class="card-header">
                <span>📸</span>
                <h3>Escáner QR</h3>
            </div>
            <div class="card-body">
                <p class="card-desc">Apunte la cámara al código QR del estudiante o suba una imagen del código.</p>
                <div id="reader"></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <span>⌨️</span>
                <h3>Ingreso Manual</h3>
            </div>
            <div class="card-body">
                <p class="card-desc">Si el escáner no funciona, ingrese la matrícula del estudiante directamente.</p>
                <form id="form-manual">
                    <div class="input-group">
                        <input class="input-field" type="text" id="matricula_manual" placeholder="Ej. QR-001" required>
                        <button class="btn-submit" type="submit">Registrar</button>
                    </div>
                </form>

                <div class="divider"><span>Estado del día</span></div>

                <p class="card-desc" style="margin:0; line-height:1.8;">
                    Use el botón de abajo al finalizar la clase para enviar automáticamente el reporte de asistencia al correo del docente.
                </p>
            </div>
        </div>

    </div>

    <button class="btn-reporte" onclick="enviarReporte()">
        ✉️ Cerrar Clase y Enviar Reporte al Docente
    </button>
</main>

<footer>
    Sistema de Control de Asistencia &mdash; Uso exclusivo institucional
</footer>

<script>
    // Fecha en header
    const opciones = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById('fecha-hoy').textContent = new Date().toLocaleDateString('es-SV', opciones);

    let ultimoQR = "";

    function onScanSuccess(decodedText) {
        if (decodedText !== ultimoQR) {
            ultimoQR = decodedText;
            registrarAsistencia(decodedText);
        }
    }

    document.getElementById('form-manual').addEventListener('submit', function(e) {
        e.preventDefault();
        let matricula = document.getElementById('matricula_manual').value;
        registrarAsistencia(matricula);
        document.getElementById('matricula_manual').value = '';
    });

    function registrarAsistencia(matricula) {
        let resDiv = document.getElementById('resultado');
        resDiv.className = "neutro";
        resDiv.innerHTML = "Procesando...";

        fetch('registrar.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'matricula=' + encodeURIComponent(matricula)
        })
        .then(r => r.json())
        .then(data => {
            resDiv.className = data.status;
            resDiv.innerHTML = data.mensaje;
            setTimeout(() => { ultimoQR = ""; }, 3000);
        })
        .catch(() => {
            resDiv.className = "error";
            resDiv.innerHTML = "Error de conexión con el servidor.";
        });
    }

    function enviarReporte() {
        if (confirm("¿Confirma que desea cerrar la clase y enviar el reporte al docente?")) {
            fetch('enviar_reporte.php')
            .then(r => r.text())
            .then(data => alert(data));
        }
    }

    let html5QrcodeScanner = new Html5QrcodeScanner("reader", { fps: 10, qrbox: {width: 220, height: 220} }, false);
    html5QrcodeScanner.render(onScanSuccess);
</script>

</body>
</html>