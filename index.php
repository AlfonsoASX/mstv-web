<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Control de Seguridad - Plataforma Web</title>
  <style>
    :root {
      --bg: #0e1116;
      --panel: #161b22;
      --muted: #8b949e;
      --primary: #22c55e;
      --accent: #38bdf8;
      --danger: #ef4444;
      --warning: #f97316;
      --radius: 14px;
      --border: 1px solid rgba(255, 255, 255, 0.08);
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      background: radial-gradient(circle at 10% 20%, rgba(56, 189, 248, 0.08), transparent 25%),
                  radial-gradient(circle at 90% 10%, rgba(34, 197, 94, 0.07), transparent 25%),
                  var(--bg);
      color: #e5e7eb;
      min-height: 100vh;
    }

    header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 18px 28px;
      border-bottom: var(--border);
      backdrop-filter: blur(8px);
      position: sticky;
      top: 0;
      background: rgba(14, 17, 22, 0.9);
      z-index: 10;
    }

    .brand {
      display: flex;
      align-items: center;
      gap: 12px;
      font-weight: 700;
      letter-spacing: -0.01em;
    }

    .brand-logo {
      width: 40px;
      height: 40px;
      border-radius: 12px;
      background: linear-gradient(135deg, #22c55e, #38bdf8);
      display: grid;
      place-items: center;
      color: #0e1116;
      font-weight: 800;
      font-size: 18px;
      box-shadow: 0 12px 30px rgba(34, 197, 94, 0.35);
    }

    .nav {
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
    }

    .nav button {
      border: var(--border);
      background: #111722;
      color: #e5e7eb;
      padding: 10px 14px;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.2s ease;
      font-weight: 600;
    }

    .nav button.active {
      background: linear-gradient(135deg, rgba(34, 197, 94, 0.16), rgba(56, 189, 248, 0.14));
      color: #fff;
      border-color: rgba(56, 189, 248, 0.3);
      box-shadow: 0 8px 20px rgba(56, 189, 248, 0.18);
    }

    main {
      padding: 28px;
      max-width: 1400px;
      margin: 0 auto 60px;
      display: grid;
      gap: 22px;
    }

    .grid {
      display: grid;
      gap: 16px;
    }

    .grid.cols-3 {
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    }

    .grid.cols-2 {
      grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
    }

    .panel {
      background: rgba(17, 23, 34, 0.9);
      border: var(--border);
      border-radius: var(--radius);
      padding: 18px;
      box-shadow: 0 10px 40px rgba(0, 0, 0, 0.25);
    }

    .panel h2 {
      margin: 0 0 10px;
      font-size: 18px;
      letter-spacing: -0.01em;
    }

    .muted { color: var(--muted); font-size: 14px; }

    .kpi {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 10px 0;
    }

    .kpi .badge {
      width: 42px;
      height: 42px;
      border-radius: 12px;
      display: grid;
      place-items: center;
      font-weight: 700;
      color: #0e1116;
    }

    .progress {
      width: 100%;
      height: 8px;
      background: #0f1729;
      border-radius: 999px;
      overflow: hidden;
      border: var(--border);
    }

    .progress span { height: 100%; display: block; border-radius: inherit; }

    .tag {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 6px 10px;
      border-radius: 10px;
      background: rgba(56, 189, 248, 0.15);
      color: #e5e7eb;
      font-weight: 600;
      border: var(--border);
      font-size: 13px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }

    th, td {
      padding: 10px;
      border-bottom: var(--border);
      text-align: left;
    }

    th { color: #cbd5e1; font-size: 13px; }

    tr:hover td { background: rgba(255, 255, 255, 0.02); }

    .pill {
      padding: 5px 10px;
      border-radius: 12px;
      background: rgba(34, 197, 94, 0.14);
      color: #bbf7d0;
      font-weight: 700;
      font-size: 12px;
      letter-spacing: 0.02em;
      text-transform: uppercase;
    }

    .pill.danger { background: rgba(239, 68, 68, 0.15); color: #fecdd3; }
    .pill.warning { background: rgba(249, 115, 22, 0.18); color: #fed7aa; }
    .pill.info { background: rgba(56, 189, 248, 0.15); color: #bae6fd; }

    .actions {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
    }

    .btn {
      border: var(--border);
      background: #111722;
      color: #e5e7eb;
      padding: 8px 12px;
      border-radius: 10px;
      cursor: pointer;
      font-weight: 700;
      transition: all 0.2s ease;
    }

    .btn.primary { background: linear-gradient(135deg, #22c55e, #38bdf8); color: #0f1729; border: none; }
    .btn.ghost { background: transparent; }
    .btn.danger { background: rgba(239, 68, 68, 0.12); color: #fecdd3; }

    .btn:hover { transform: translateY(-1px); }

    .section-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
    }

    .list {
      display: grid;
      gap: 10px;
    }

    .timeline-item {
      display: grid;
      grid-template-columns: 36px 1fr;
      gap: 12px;
      align-items: start;
      padding: 10px 0;
      border-bottom: var(--border);
    }

    .bubble {
      background: #0f1729;
      border: var(--border);
      padding: 10px 12px;
      border-radius: 12px;
      color: #e5e7eb;
      line-height: 1.5;
    }

    .status-dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background: var(--primary);
      box-shadow: 0 0 0 6px rgba(34, 197, 94, 0.12);
    }

    .status-dot.danger { background: var(--danger); box-shadow: 0 0 0 6px rgba(239, 68, 68, 0.15); }
    .status-dot.warning { background: var(--warning); box-shadow: 0 0 0 6px rgba(249, 115, 22, 0.18); }

    .app-section { display: none; }
    .app-section.active { display: block; }

    input, select, textarea {
      width: 100%;
      padding: 10px;
      border-radius: 10px;
      border: var(--border);
      background: #0f1729;
      color: #e5e7eb;
      font-family: inherit;
    }

    label { display: block; margin-bottom: 6px; font-size: 13px; color: #cbd5e1; }

    form.grid { grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }

    .chip-row { display: flex; flex-wrap: wrap; gap: 10px; }

    @media (max-width: 768px) {
      header { flex-direction: column; align-items: flex-start; gap: 12px; }
      main { padding: 18px; }
    }
  </style>
</head>
<body>
  <header>
    <div class="brand">
      <div class="brand-logo">CS</div>
      <div>
        <div>Control de Seguridad</div>
        <div class="muted">Dashboard Web · Supervisión · RH · Nómina</div>
      </div>
    </div>
    <div class="nav" id="navigation"></div>
  </header>

  <main>
    <section class="app-section active" id="section-dashboard">
      <div class="section-header">
        <div>
          <h1 style="margin:0">Dashboard Ejecutivo</h1>
          <p class="muted">KPIs globales, alertas en tiempo real y bitácora consolidada.</p>
        </div>
        <div class="actions">
          <button class="btn primary">Exportar KPIs (CSV)</button>
          <button class="btn">Configurar alertas</button>
        </div>
      </div>
      <div class="grid cols-3">
        <div class="panel">
          <div class="kpi">
            <div class="badge" style="background:#22c55e1f;color:#bbf7d0;">95%</div>
            <div>
              <strong>Puntualidad global</strong>
              <div class="muted">Guardias dentro de geocerca y rostro validado</div>
            </div>
          </div>
          <div class="progress"><span style="width:95%;background:linear-gradient(90deg,#22c55e,#38bdf8)"></span></div>
        </div>
        <div class="panel">
          <div class="kpi">
            <div class="badge" style="background:#f973161f;color:#fed7aa;">7</div>
            <div>
              <strong>Alertas urgentes</strong>
              <div class="muted">Incidencias que notifican por SMS/Correo</div>
            </div>
          </div>
          <div class="progress"><span style="width:70%;background:linear-gradient(90deg,#f97316,#fb7185)"></span></div>
        </div>
        <div class="panel">
          <div class="kpi">
            <div class="badge" style="background:#38bdf81f;color:#bae6fd;">12</div>
            <div>
              <strong>Rechazos faciales</strong>
              <div class="muted">Bloques de liveness / match 1:1 fallido</div>
            </div>
          </div>
          <div class="progress"><span style="width:40%;background:linear-gradient(90deg,#38bdf8,#22c55e)"></span></div>
        </div>
      </div>

      <div class="grid cols-2">
        <div class="panel">
          <div class="section-header">
            <h2>Checadas y evidencias</h2>
            <span class="tag">Validación GPS + Rostro</span>
          </div>
          <table id="checadas-table"></table>
        </div>
        <div class="panel">
          <div class="section-header">
            <h2>Bitácora global</h2>
            <span class="tag">Auditoría técnica</span>
          </div>
          <div class="list" id="bitacora-list"></div>
        </div>
      </div>

      <div class="panel">
        <div class="section-header">
          <h2>Alertas y KPIs por cliente</h2>
          <div class="actions">
            <select id="kpi-filter">
              <option value="global">Vista global</option>
              <option value="cliente">Por cliente</option>
              <option value="sitio">Por sitio</option>
              <option value="supervisor">Por supervisor</option>
            </select>
            <button class="btn ghost">Aplicar filtros</button>
          </div>
        </div>
        <div class="grid cols-3" id="kpi-grid"></div>
      </div>
    </section>

    <section class="app-section" id="section-supervision">
      <div class="section-header">
        <div>
          <h1 style="margin:0">Supervisor de Zona</h1>
          <p class="muted">Turnos extra, hora extra menos, agenda y rotaciones.</p>
        </div>
        <div class="actions">
          <button class="btn primary">Crear turno extra</button>
          <button class="btn">Aplicar hora extra menos</button>
        </div>
      </div>

      <div class="grid cols-2">
        <div class="panel">
          <h2>Agenda y rotaciones</h2>
          <table id="agenda-table"></table>
        </div>
        <div class="panel">
          <h2>Bitácora de sitio</h2>
          <div class="list" id="bitacora-sitio"></div>
        </div>
      </div>

      <div class="panel">
        <div class="section-header">
          <h2>Incidencias (Supervisor)</h2>
          <div class="actions">
            <button class="btn ghost">Ver urgentes</button>
            <button class="btn">Bandeja completa</button>
          </div>
        </div>
        <table id="incidencias-supervisor"></table>
      </div>
    </section>

    <section class="app-section" id="section-rh">
      <div class="section-header">
        <div>
          <h1 style="margin:0">Administración, RH & Nómina</h1>
          <p class="muted">Gestión de usuarios, sitios, personas, nómina y capacitación.</p>
        </div>
        <div class="actions">
          <button class="btn primary">Agregar persona</button>
          <button class="btn">Subir contrato</button>
        </div>
      </div>

      <div class="grid cols-2">
        <div class="panel">
          <div class="section-header">
            <h2>Personas y documentos</h2>
            <span class="tag">Caducidades y base de personal</span>
          </div>
          <table id="personas-table"></table>
        </div>
        <div class="panel">
          <div class="section-header">
            <h2>Capacitación y cumplimiento</h2>
            <span class="tag">Onboarding</span>
          </div>
          <div class="list" id="videos-list"></div>
        </div>
      </div>

      <div class="panel">
        <div class="section-header">
          <h2>Nómina</h2>
          <div class="actions">
            <button class="btn ghost">Configurar layout</button>
            <button class="btn primary">Exportar CSV</button>
          </div>
        </div>
        <table id="nomina-table"></table>
      </div>
    </section>

    <section class="app-section" id="section-sitios">
      <div class="section-header">
        <div>
          <h1 style="margin:0">Sitios, geocercas y clientes</h1>
          <p class="muted">Editor de geocercas, parámetros de llegada y portal del cliente.</p>
        </div>
        <div class="actions">
          <button class="btn primary">Agregar sitio</button>
          <button class="btn ghost">Invitar cliente</button>
        </div>
      </div>

      <div class="grid cols-2">
        <div class="panel">
          <div class="section-header">
            <h2>Catálogo de sitios</h2>
            <input id="site-search" placeholder="Buscar por cliente o sitio" />
          </div>
          <table id="sitios-table"></table>
        </div>
        <div class="panel">
          <h2>Editor de geocerca</h2>
          <div style="background:linear-gradient(135deg,rgba(34,197,94,0.08),rgba(56,189,248,0.08));border:var(--border);border-radius:12px;padding:14px;">
            <p class="muted">Simulación: geocerca circular / poligonal.</p>
            <div class="chip-row" id="geofence-tags"></div>
            <form class="grid" style="margin-top:12px;">
              <div>
                <label>Latitud</label>
                <input id="geo-lat" type="text" placeholder="19.4326" />
              </div>
              <div>
                <label>Longitud</label>
                <input id="geo-lng" type="text" placeholder="-99.1332" />
              </div>
              <div>
                <label>Radio (m)</label>
                <input id="geo-radio" type="number" value="150" />
              </div>
              <div>
                <label>Tipo</label>
                <select id="geo-type">
                  <option value="circular">Geocerca circular</option>
                  <option value="poligonal">Geocerca poligonal</option>
                </select>
              </div>
            </form>
            <div class="actions" style="margin-top:12px;">
              <button class="btn primary" id="geo-apply">Guardar geocerca</button>
              <button class="btn ghost" id="geo-reset">Restablecer</button>
            </div>
          </div>
        </div>
      </div>

      <div class="panel">
        <div class="section-header">
          <h2>Portal de cliente (solo lectura)</h2>
          <span class="tag">Alertas + bitácora + incidencias</span>
        </div>
        <table id="portal-cliente"></table>
      </div>
    </section>

    <section class="app-section" id="section-config">
      <div class="section-header">
        <div>
          <h1 style="margin:0">Configuración y auditoría</h1>
          <p class="muted">Políticas de sesión, permisos finos y bitácora técnica.</p>
        </div>
        <div class="actions">
          <button class="btn primary">Guardar configuración</button>
          <button class="btn ghost">Recargar</button>
        </div>
      </div>

      <div class="grid cols-2">
        <div class="panel">
          <h2>Parámetros globales</h2>
          <form class="grid">
            <div>
              <label>Expiración de sesión (minutos)</label>
              <input type="number" value="30" />
            </div>
            <div>
              <label>Longitud mínima de contraseña</label>
              <input type="number" value="10" />
            </div>
            <div>
              <label>Notificaciones urgentes</label>
              <select>
                <option>SMS + Email</option>
                <option>Solo Email</option>
                <option>Solo SMS</option>
              </select>
            </div>
            <div>
              <label>Filtro antigroserías</label>
              <select>
                <option>Estricto</option>
                <option>Moderado</option>
                <option>Desactivado</option>
              </select>
            </div>
          </form>
        </div>
        <div class="panel">
          <div class="section-header">
            <h2>Roles y permisos</h2>
            <span class="tag">Matriz de acciones</span>
          </div>
          <table id="permisos-table"></table>
        </div>
      </div>

      <div class="panel">
        <div class="section-header">
          <h2>Auditoría técnica</h2>
          <div class="actions">
            <input id="audit-search" placeholder="Buscar por usuario o entidad" style="width:220px" />
            <button class="btn ghost" id="audit-clear">Limpiar</button>
          </div>
        </div>
        <div class="list" id="auditoria-list"></div>
      </div>
    </section>
  </main>

  <script>
    const navConfig = [
      { id: 'dashboard', label: 'Dashboard' },
      { id: 'supervision', label: 'Supervisor' },
      { id: 'rh', label: 'RH / Nómina' },
      { id: 'sitios', label: 'Sitios & Geocercas' },
      { id: 'config', label: 'Configuración' }
    ];

    const checadas = [
      { guardia: 'María López', sitio: 'Caseta 12', tipo: 'entrada', estado: 'válida', fecha: '2024-08-18 06:00', comentario: 'Sin novedades', geo: true, rostro: true },
      { guardia: 'Carlos Ruiz', sitio: 'Parque Norte', tipo: 'salida', estado: 'válida', fecha: '2024-08-18 07:00', comentario: 'Turno normal', geo: true, rostro: true },
      { guardia: 'Luis Ortega', sitio: 'Caseta 8', tipo: 'llegada', estado: 'rechazada', fecha: '2024-08-18 08:00', comentario: 'Fuera de geocerca', geo: false, rostro: true },
      { guardia: 'Ana Pérez', sitio: 'Torre 4', tipo: 'extra_inicio', estado: 'válida', fecha: '2024-08-18 09:10', comentario: 'Turno extra', geo: true, rostro: true },
    ];

    const incidencias = [
      { sitio: 'Caseta 12', tipo: 'seguridad', prioridad: 'alta', estado: 'pendiente', guardia: 'María López', texto: 'Intento de acceso no autorizado', urgencia: true },
      { sitio: 'Parque Norte', tipo: 'operacion', prioridad: 'media', estado: 'atendido', guardia: 'Carlos Ruiz', texto: 'Sensor puerta requiere mantenimiento', urgencia: false },
      { sitio: 'Torre 4', tipo: 'cliente', prioridad: 'baja', estado: 'cerrado', guardia: 'Ana Pérez', texto: 'Solicitud de reporte semanal', urgencia: false },
    ];

    const bitacora = [
      { actor: 'Admin', accion: 'Actualizó geocerca', entidad: 'Sitio Caseta 12', fecha: '08:10' },
      { actor: 'Supervisor', accion: 'Aprobó turno extra', entidad: 'Guardia Ana', fecha: '08:02' },
      { actor: 'Sistema', accion: 'Envió alerta urgente', entidad: 'Incidencia #204', fecha: '07:55' },
      { actor: 'RH', accion: 'Subió contrato', entidad: 'Guardia Luis', fecha: '07:40' },
    ];

    const agenda = [
      { fecha: '18 Ago', guardia: 'María López', sitio: 'Caseta 12', jornada: '06:00 - 14:00', tipo: 'ordinaria' },
      { fecha: '18 Ago', guardia: 'Ana Pérez', sitio: 'Torre 4', jornada: '09:00 - 15:00', tipo: 'extra' },
      { fecha: '19 Ago', guardia: 'Carlos Ruiz', sitio: 'Parque Norte', jornada: '07:00 - 15:00', tipo: 'ordinaria' },
    ];

    const personas = [
      { nombre: 'Luis Ortega', rol: 'Guardia', sitio: 'Caseta 8', docs: 'INE, Contrato', vigencia: '2025-01-01' },
      { nombre: 'Ana Pérez', rol: 'Guardia', sitio: 'Torre 4', docs: 'INE, Expediente', vigencia: '2024-11-12' },
      { nombre: 'Carlos Ruiz', rol: 'Supervisor', sitio: 'Zona Norte', docs: 'INE', vigencia: '2026-03-10' },
    ];

    const videos = [
      { titulo: 'Protocolo de Llegada', obligatorio: true, avance: 100 },
      { titulo: 'Uso de radio y comunicación', obligatorio: true, avance: 80 },
      { titulo: 'Atención al cliente', obligatorio: false, avance: 65 },
    ];

    const nomina = [
      { guardia: 'María López', horas: 40, extra: 4, descuentos: 0, total: '$6,800', layout: 'CSV listos' },
      { guardia: 'Ana Pérez', horas: 32, extra: 6, descuentos: 1, total: '$6,200', layout: 'CSV listos' },
      { guardia: 'Luis Ortega', horas: 20, extra: 0, descuentos: 3, total: '$3,200', layout: 'Pendiente validación' },
    ];

    const sitios = [
      { cliente: 'Residencial Álamo', sitio: 'Caseta 12', estado: 'operativo', geocerca: 'Circular 150m', alertas: 2 },
      { cliente: 'Parque Norte', sitio: 'Caseta central', estado: 'operativo', geocerca: 'Poligonal 6 pts', alertas: 1 },
      { cliente: 'Torre 4', sitio: 'Lobby', estado: 'incidencias', geocerca: 'Circular 120m', alertas: 3 },
    ];

    const portalCliente = [
      { cliente: 'Residencial Álamo', puntualidad: '96%', incidencias: 1, extras: 2, ultimo: '08:10 Entrada guardia' },
      { cliente: 'Parque Norte', puntualidad: '92%', incidencias: 0, extras: 1, ultimo: '07:50 Turno extra aprobado' },
      { cliente: 'Torre 4', puntualidad: '88%', incidencias: 2, extras: 3, ultimo: '08:05 Alerta urgente' },
    ];

    const permisos = [
      { recurso: 'Checadas', guardia: 'Ver/Crear', supervisor: 'Ver/Crear', rh: 'Ver', nomina: 'Ver', admin: 'Ver/Crear' },
      { recurso: 'Incidencias', guardia: 'Crear', supervisor: 'Crear', rh: 'Crear', nomina: '-', admin: 'Crear' },
      { recurso: 'Hora extra menos', guardia: '-', supervisor: 'Ajustar', rh: '-', nomina: '-', admin: 'Ajustar' },
      { recurso: 'Sitios/Geocercas', guardia: '-', supervisor: '-', rh: '-', nomina: '-', admin: 'Gestionar' },
      { recurso: 'Nómina', guardia: '-', supervisor: '-', rh: 'Exportar', nomina: 'Configurar', admin: 'Configurar' },
    ];

    const auditoria = [
      { usuario: 'Admin', accion: 'Alta de sitio', fecha: '2024-08-18 08:00', entidad: 'Sitio #22' },
      { usuario: 'Nomina', accion: 'Exportó layout', fecha: '2024-08-18 07:40', entidad: 'CSV semana 33' },
      { usuario: 'Supervisor', accion: 'Hora extra menos', fecha: '2024-08-18 07:25', entidad: 'Guardia Ana' },
      { usuario: 'Sistema', accion: 'Bloqueo por intentos fallidos', fecha: '2024-08-18 07:10', entidad: 'Usuario guardia' },
    ];

    const geofencePresets = [
      'Zona circular 150m',
      'Polígono 6 vértices',
      'Validación GPS estricta',
      'Llegada 10 min antes',
      'Permitir turno extra'
    ];

    function buildNavigation() {
      const nav = document.getElementById('navigation');
      nav.innerHTML = navConfig.map((item, idx) => `
        <button data-target="${item.id}" class="${idx === 0 ? 'active' : ''}">${item.label}</button>
      `).join('');
      nav.querySelectorAll('button').forEach(btn => {
        btn.addEventListener('click', () => {
          document.querySelectorAll('.nav button').forEach(b => b.classList.remove('active'));
          btn.classList.add('active');
          showSection(btn.dataset.target);
        });
      });
    }

    function showSection(section) {
      document.querySelectorAll('.app-section').forEach(sec => sec.classList.remove('active'));
      document.getElementById(`section-${section}`).classList.add('active');
    }

    function renderChecadas() {
      const table = document.getElementById('checadas-table');
      table.innerHTML = `
        <tr><th>Guardia</th><th>Sitio</th><th>Tipo</th><th>Fecha/Hora</th><th>Geo</th><th>Rostro</th><th>Comentario</th></tr>
        ${checadas.map(row => `
          <tr>
            <td>${row.guardia}</td>
            <td>${row.sitio}</td>
            <td><span class="pill ${row.tipo.includes('extra') ? 'info' : ''}">${row.tipo}</span></td>
            <td>${row.fecha}</td>
            <td>${row.geo ? '✓' : '✕'}</td>
            <td>${row.rostro ? '✓' : '✕'}</td>
            <td>${row.comentario}</td>
          </tr>
        `).join('')}`;
    }

    function renderBitacora() {
      const list = document.getElementById('bitacora-list');
      list.innerHTML = bitacora.map(item => `
        <div class="timeline-item">
          <div class="status-dot"></div>
          <div>
            <strong>${item.actor}</strong> ${item.accion}
            <div class="muted">${item.entidad} · ${item.fecha}</div>
          </div>
        </div>
      `).join('');
    }

    function renderKPIs() {
      const grid = document.getElementById('kpi-grid');
      const cards = [
        { titulo: 'Puntualidad', valor: '95%', detalle: 'Llegadas dentro de geocerca', color: '#22c55e' },
        { titulo: 'Absentismo', valor: '4%', detalle: 'Guardias sin checada de entrada', color: '#f97316' },
        { titulo: 'Rechazos faciales', valor: '12', detalle: 'Liveness / match 1:1 fallido', color: '#38bdf8' },
        { titulo: 'Incidencias', valor: '21', detalle: 'Pendientes: 5 · Urgentes: 2', color: '#fb7185' },
        { titulo: 'Costo extras', valor: '$42,500', detalle: 'Semana actual', color: '#a855f7' },
        { titulo: 'Exportaciones', valor: 'CSV / Excel', detalle: 'Nómina lista', color: '#f59e0b' },
      ];
      grid.innerHTML = cards.map(card => `
        <div class="panel">
          <div class="kpi">
            <div class="badge" style="background:${card.color}1f;color:#fff;">${card.valor}</div>
            <div>
              <strong>${card.titulo}</strong>
              <div class="muted">${card.detalle}</div>
            </div>
          </div>
        </div>
      `).join('');
    }

    function renderAgenda() {
      const table = document.getElementById('agenda-table');
      table.innerHTML = `
        <tr><th>Fecha</th><th>Guardia</th><th>Sitio</th><th>Jornada</th><th>Tipo</th></tr>
        ${agenda.map(row => `
          <tr>
            <td>${row.fecha}</td>
            <td>${row.guardia}</td>
            <td>${row.sitio}</td>
            <td>${row.jornada}</td>
            <td><span class="pill ${row.tipo === 'extra' ? 'info' : ''}">${row.tipo}</span></td>
          </tr>
        `).join('')}`;
    }

    function renderBitacoraSitio() {
      const list = document.getElementById('bitacora-sitio');
      list.innerHTML = bitacora.map(item => `
        <div class="timeline-item">
          <div class="status-dot ${item.actor === 'Sistema' ? 'warning' : ''}"></div>
          <div>
            <strong>${item.actor}</strong> ${item.accion}
            <div class="muted">${item.entidad} · ${item.fecha}</div>
          </div>
        </div>
      `).join('');
    }

    function renderIncidenciasSupervisor() {
      const table = document.getElementById('incidencias-supervisor');
      table.innerHTML = `
        <tr><th>Sitio</th><th>Tipo</th><th>Prioridad</th><th>Estado</th><th>Guardia</th><th>Detalle</th></tr>
        ${incidencias.map(row => `
          <tr>
            <td>${row.sitio}</td>
            <td>${row.tipo}</td>
            <td><span class="pill ${row.prioridad === 'alta' ? 'danger' : row.prioridad === 'media' ? 'warning' : ''}">${row.prioridad}</span></td>
            <td>${row.estado}</td>
            <td>${row.guardia}</td>
            <td>${row.texto}</td>
          </tr>
        `).join('')}`;
    }

    function renderPersonas() {
      const table = document.getElementById('personas-table');
      table.innerHTML = `
        <tr><th>Nombre</th><th>Rol</th><th>Asignación</th><th>Documentos</th><th>Vigencia</th></tr>
        ${personas.map(row => `
          <tr>
            <td>${row.nombre}</td>
            <td>${row.rol}</td>
            <td>${row.sitio}</td>
            <td>${row.docs}</td>
            <td>${row.vigencia}</td>
          </tr>
        `).join('')}`;
    }

    function renderVideos() {
      const list = document.getElementById('videos-list');
      list.innerHTML = videos.map(video => `
        <div class="timeline-item">
          <div class="status-dot ${video.obligatorio ? '' : 'warning'}"></div>
          <div>
            <strong>${video.titulo}</strong>
            <div class="muted">${video.obligatorio ? 'Obligatorio' : 'Opcional'} · Avance ${video.avance}%</div>
            <div class="progress"><span style="width:${video.avance}%;background:linear-gradient(90deg,#38bdf8,#22c55e)"></span></div>
          </div>
        </div>
      `).join('');
    }

    function renderNomina() {
      const table = document.getElementById('nomina-table');
      table.innerHTML = `
        <tr><th>Guardia</th><th>Horas</th><th>Extra</th><th>Descuentos</th><th>Total</th><th>Layout</th></tr>
        ${nomina.map(row => `
          <tr>
            <td>${row.guardia}</td>
            <td>${row.horas}</td>
            <td>${row.extra}</td>
            <td>${row.descuentos}</td>
            <td>${row.total}</td>
            <td>${row.layout}</td>
          </tr>
        `).join('')}`;
    }

    function renderSitios(filter = '') {
      const table = document.getElementById('sitios-table');
      const filtered = sitios.filter(s => `${s.cliente} ${s.sitio}`.toLowerCase().includes(filter.toLowerCase()));
      table.innerHTML = `
        <tr><th>Cliente</th><th>Sitio</th><th>Estado</th><th>Geocerca</th><th>Alertas</th></tr>
        ${filtered.map(row => `
          <tr>
            <td>${row.cliente}</td>
            <td>${row.sitio}</td>
            <td><span class="pill ${row.estado === 'incidencias' ? 'warning' : ''}">${row.estado}</span></td>
            <td>${row.geocerca}</td>
            <td>${row.alertas}</td>
          </tr>
        `).join('')}`;
    }

    function renderPortalCliente() {
      const table = document.getElementById('portal-cliente');
      table.innerHTML = `
        <tr><th>Cliente</th><th>Puntualidad</th><th>Incidencias</th><th>Extras</th><th>Último evento</th></tr>
        ${portalCliente.map(row => `
          <tr>
            <td>${row.cliente}</td>
            <td>${row.puntualidad}</td>
            <td>${row.incidencias}</td>
            <td>${row.extras}</td>
            <td>${row.ultimo}</td>
          </tr>
        `).join('')}`;
    }

    function renderGeofenceTags() {
      const container = document.getElementById('geofence-tags');
      container.innerHTML = geofencePresets.map(tag => `<span class="tag">${tag}</span>`).join('');
    }

    function renderPermisos() {
      const table = document.getElementById('permisos-table');
      table.innerHTML = `
        <tr><th>Recurso</th><th>Guardia</th><th>Supervisor</th><th>RH</th><th>Nómina</th><th>Admin</th></tr>
        ${permisos.map(row => `
          <tr>
            <td>${row.recurso}</td>
            <td>${row.guardia}</td>
            <td>${row.supervisor}</td>
            <td>${row.rh}</td>
            <td>${row.nomina}</td>
            <td>${row.admin}</td>
          </tr>
        `).join('')}`;
    }

    function renderAuditoria(filter = '') {
      const list = document.getElementById('auditoria-list');
      const filtered = auditoria.filter(item => `${item.usuario} ${item.entidad}`.toLowerCase().includes(filter.toLowerCase()));
      list.innerHTML = filtered.map(item => `
        <div class="timeline-item">
          <div class="status-dot"></div>
          <div>
            <strong>${item.usuario}</strong> ${item.accion}
            <div class="muted">${item.entidad} · ${item.fecha}</div>
          </div>
        </div>
      `).join('');
    }

    function renderPortal() {
      renderChecadas();
      renderBitacora();
      renderKPIs();
      renderAgenda();
      renderBitacoraSitio();
      renderIncidenciasSupervisor();
      renderPersonas();
      renderVideos();
      renderNomina();
      renderSitios();
      renderPortalCliente();
      renderGeofenceTags();
      renderPermisos();
      renderAuditoria();
    }

    function wireEvents() {
      document.getElementById('site-search').addEventListener('input', (ev) => {
        renderSitios(ev.target.value);
      });

      document.getElementById('geo-apply').addEventListener('click', () => {
        const lat = document.getElementById('geo-lat').value || '19.4326';
        const lng = document.getElementById('geo-lng').value || '-99.1332';
        const radio = document.getElementById('geo-radio').value || '150';
        const type = document.getElementById('geo-type').value;
        alert(`Geocerca guardada (tipo ${type}) en ${lat}, ${lng} con ${radio}m.`);
      });

      document.getElementById('geo-reset').addEventListener('click', () => {
        document.getElementById('geo-lat').value = '';
        document.getElementById('geo-lng').value = '';
        document.getElementById('geo-radio').value = 150;
        document.getElementById('geo-type').value = 'circular';
      });

      document.getElementById('audit-search').addEventListener('input', (ev) => {
        renderAuditoria(ev.target.value);
      });

      document.getElementById('audit-clear').addEventListener('click', () => {
        document.getElementById('audit-search').value = '';
        renderAuditoria();
      });
    }

    buildNavigation();
    renderPortal();
    wireEvents();
  </script>
</body>
</html>
