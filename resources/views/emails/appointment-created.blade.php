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
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            padding: 40px 20px;
            text-align: center;
            border-top: 4px solid #1e40af;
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
            color: #1e40af;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 15px;
            border-bottom: 2px solid #dbeafe;
            padding-bottom: 10px;
        }
        .info-box {
            background-color: #f0f9ff;
            border-left: 4px solid #3b82f6;
            padding: 15px;
            margin: 10px 0;
            border-radius: 4px;
        }
        .info-box-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0f2fe;
        }
        .info-box-row:last-child {
            border-bottom: none;
        }
        .info-box-label {
            font-weight: 600;
            color: #1e40af;
            min-width: 140px;
        }
        .info-box-value {
            color: #374151;
        }
        .status-pending {
            display: inline-block;
            background-color: #fef3c7;
            color: #92400e;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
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
            color: #3b82f6;
            margin: 0 0 5px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">💙 MedCitas</div>
            <h1>Solicitud Recibida</h1>
            <p>Tu cita ha sido registrada exitosamente</p>
        </div>

        <div class="content">
            <div class="greeting">
                Hola <strong>{{ $appointment->patient_name }}</strong>,
            </div>

            <p>Gracias por confiar en nosotros. Tu solicitud de cita con el <strong>Dr. {{ $doctor->name }}</strong> en <strong>Medicina Interna</strong> ha sido recibida.</p>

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
                        <span class="info-box-label">Fecha y Hora:</span>
                        <span class="info-box-value">{{ $appointment->getScheduledAtForDisplay() }}</span>
                    </div>
                    <div class="info-box-row">
                        <span class="info-box-label">Referencia:</span>
                        <span class="info-box-value"><code style="background: #e0e7ff; padding: 2px 6px; border-radius: 3px;">{{ $appointment->slug }}</code></span>
                    </div>
                    <div class="info-box-row">
                        <span class="info-box-label">Estado:</span>
                        <span class="info-box-value"><span class="status-pending">⏳ Pendiente de confirmación</span></span>
                    </div>
                </div>
            </div>

            <p style="background-color: #eff6ff; border-left: 4px solid #0284c7; padding: 15px; border-radius: 4px; color: #0c4a6e; font-size: 14px;">
                <strong>¿Qué sucede ahora?</strong> Nuestro equipo médico revisará tu solicitud. Recibirás un correo de confirmación cuando tu cita sea aceptada, o una notificación en caso de no poder atenderla.
            </p>

            <center>
                <a href="{{ url('/') }}" class="button">Ver estado de tu cita</a>
            </center>

            <div class="section" style="border-top: 1px solid #e5e7eb; padding-top: 20px;">
                <div class="section-title">❓ Preguntas frecuentes</div>
                <ul style="color: #374151; font-size: 14px; line-height: 1.8;">
                    <li><strong>¿Puedo cancelar mi solicitud?</strong> Sí, contacta con nosotros antes de tu cita.</li>
                    <li><strong>¿Necesito llevar documentos?</strong> Sí, trae tu ID y carné de seguro médico.</li>
                    <li><strong>¿Debo llegar con anticipación?</strong> Recomendamos 10 minutos antes.</li>
                </ul>
            </div>
        </div>

        <div class="footer">
            <p><strong>Plataforma de Citas - Medicina Interna</strong></p>
            <p>📧 noreply@medicinainterna.local</p>
            <p>&copy; {{ date('Y') }} Todos los derechos reservados</p>
        </div>
    </div>
</body>
</html>
