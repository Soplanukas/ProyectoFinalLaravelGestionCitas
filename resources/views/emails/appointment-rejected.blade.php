<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Helvetica', 'Arial', sans-serif;
            line-height: 1.5;
            color: #1f2937;
            background-color: #f9fafb;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }
        .header {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
            border-top: 4px solid #b91c1c;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
        }
        .header p {
            margin: 10px 0 0 0;
            font-size: 14px;
            opacity: 0.9;
        }
        .content {
            padding: 40px 20px;
        }
        .greeting {
            font-size: 16px;
            margin-bottom: 20px;
        }
        .section {
            margin: 30px 0;
        }
        .section-title {
            font-size: 14px;
            font-weight: 700;
            color: #991b1b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 15px;
            border-bottom: 2px solid #fee2e2;
            padding-bottom: 10px;
        }
        .info-box {
            background-color: #fef2f2;
            border-left: 4px solid #ef4444;
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .info-box-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #fecaca;
        }
        .info-box-row:last-child {
            border-bottom: none;
        }
        .info-box-label {
            font-weight: 600;
            color: #991b1b;
            min-width: 140px;
        }
        .info-box-value {
            color: #374151;
        }
        .status-rejected {
            display: inline-block;
            background-color: #fecaca;
            color: #7f1d1d;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
        }
        .reason-box {
            background-color: #fef2f2;
            border: 2px solid #fca5a5;
            padding: 20px;
            border-radius: 6px;
            margin: 20px 0;
        }
        .reason-box-title {
            color: #991b1b;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .reason-box-content {
            color: #7f1d1d;
            line-height: 1.6;
        }
        .next-steps {
            background-color: #eff6ff;
            border-left: 4px solid #0284c7;
            padding: 20px;
            border-radius: 6px;
            margin: 15px 0;
        }
        .next-steps-title {
            color: #0c4a6e;
            font-weight: 600;
            margin-bottom: 10px;
            font-size: 14px;
        }
        .next-steps ol {
            margin: 0;
            padding-left: 20px;
            color: #0c4a6e;
            font-size: 14px;
        }
        .next-steps li {
            margin: 8px 0;
        }
        .button {
            display: inline-block;
            background-color: #3b82f6;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 14px;
            margin: 25px 0;
            transition: background-color 0.2s;
        }
        .button:hover {
            background-color: #2563eb;
        }
        .footer {
            background-color: #f9fafb;
            padding: 30px 20px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
            font-size: 12px;
            color: #6b7280;
        }
        .footer p {
            margin: 5px 0;
        }
        .logo {
            font-size: 24px;
            font-weight: 700;
            color: #ef4444;
            margin: 0 0 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">⏸️ MedCitas</div>
            <h1>Solicitud No Disponible</h1>
            <p>Lamentamos no poder atender tu solicitud</p>
        </div>

        <div class="content">
            <div class="greeting">
                Hola <strong>{{ $appointment->patient_name }}</strong>,
            </div>

            <p>Lamentamos informarte que tu solicitud de cita con el <strong>Dr. {{ $doctor->name }}</strong> no ha podido ser confirmada en este momento.</p>

            <div class="section">
                <div class="section-title">📋 Detalles de tu solicitud</div>
                <div class="info-box">
                    <div class="info-box-row">
                        <span class="info-box-label">Médico:</span>
                        <span class="info-box-value">Dr. {{ $doctor->name }}</span>
                    </div>
                    <div class="info-box-row">
                        <span class="info-box-label">Especialidad:</span>
                        <span class="info-box-value">Medicina Interna</span>
                    </div>
                    <div class="info-box-row">
                        <span class="info-box-label">Fecha Solicitada:</span>
                        <span class="info-box-value">{{ $appointment->getScheduledAtForDisplay() }}</span>
                    </div>
                    <div class="info-box-row">
                        <span class="info-box-label">Referencia:</span>
                        <span class="info-box-value"><code style="background: #fee2e2; padding: 2px 6px; border-radius: 3px;">{{ $appointment->slug }}</code></span>
                    </div>
                    <div class="info-box-row">
                        <span class="info-box-label">Estado:</span>
                        <span class="info-box-value"><span class="status-rejected">✗ No disponible</span></span>
                    </div>
                </div>
            </div>

            @if($reason)
            <div class="reason-box">
                <div class="reason-box-title">📝 Motivo</div>
                <div class="reason-box-content">{{ $reason }}</div>
            </div>
            @endif

            <div class="next-steps">
                <div class="next-steps-title">📌 ¿Qué puedes hacer ahora?</div>
                <ol>
                    <li><strong>Consulta otras fechas</strong> disponibles con el Dr. {{ $doctor->name }}</li>
                    <li><strong>Solicita cita con otro médico</strong> especialista en Medicina Interna</li>
                    <li><strong>Contáctanos directamente</strong> para obtener más opciones</li>
                </ol>
            </div>

            <center>
                <a href="{{ url('/') }}" class="button">Agendar otra cita</a>
            </center>

            <p style="background-color: #f3f4f6; border-left: 4px solid #6b7280; padding: 15px; border-radius: 4px; color: #374151; font-size: 14px;">
                <strong>💬 Necesitas hablar con nosotros?</strong> No dudes en comunicarte. Estaremos felices de ayudarte a encontrar la mejor solución para tu cita.
            </p>
        </div>

        <div class="footer">
            <p><strong>Plataforma de Citas - Medicina Interna</strong></p>
            <p>📧 noreply@medicinainterna.local | ☎️ {{ $doctor->phone ?? '+57 300 0000000' }}</p>
            <p>&copy; {{ date('Y') }} Todos los derechos reservados</p>
        </div>
    </div>
</body>
</html>
