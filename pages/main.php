<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Cemetery Map — 4 Quadrants, plots & graves (clickable graves)</title>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <style>
    :root {
      --cell-size: 18px;
      --grave-gap: 2px;
      --plot-gap: 10px;
      --plot-border: 2px;
      --quadrant-gap: 80px;
      --paper-padding: 20px;
      --label-size: 10px;
      --bg: #ffffff;
      --line: #cfcfcf;
      --dark: #333;
    }

    html,
    body {
      height: 100%;
      margin: 0;
      font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial;
      background: #f3f4f6;
    }

    .stage {
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
      box-sizing: border-box;
    }

    .paper {
      background: var(--bg);
      padding: var(--paper-padding);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
      border-radius: 8px;
      overflow: hidden;
      position: relative;
      max-width: 95vw;
      max-height: 95vh;
    }

    .viewport {
      position: relative;
      overflow: hidden;
      width: calc((5 * var(--plot-width)) * 2 + var(--quadrant-gap) + var(--plot-gap)*4);
      height: calc((7 * var(--plot-height)) * 2 + var(--quadrant-gap) + var(--plot-gap)*4);
      touch-action: none;
    }

    .map {
      position: absolute;
      left: 0;
      top: 0;
      will-change: transform;
      transform-origin: 0 0;
    }

    .cross-vertical,
    .cross-horizontal {
      position: absolute;
      background: linear-gradient(180deg, #f7f7f7, #fafafa);
      border: 1px solid var(--line);
      z-index: 2;
    }

    .cross-vertical {
      width: var(--quadrant-gap);
      top: 0;
      bottom: 0;
    }

    .cross-horizontal {
      height: var(--quadrant-gap);
      left: 0;
      right: 0;
    }

    .roundabout {
      position: absolute;
      border-radius: 50%;
      border: 3px solid var(--dark);
      z-index: 3;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 12px;
      background: #fff;
    }

    .quadrant {
      position: absolute;
      display: grid;
      grid-template-columns: repeat(5, var(--plot-width));
      grid-template-rows: repeat(7, var(--plot-height));
      gap: var(--plot-gap);
      z-index: 5;
    }

    .plot {
      position: relative;
      box-sizing: border-box;
      width: var(--plot-width);
      height: var(--plot-height);
      border: var(--plot-border) solid var(--dark);
      display: grid;
      grid-template-columns: repeat(8, var(--cell-size));
      grid-template-rows: repeat(2, var(--cell-size));
      gap: var(--grave-gap);
      background: #fff;
      overflow: visible;
    }

    .grave {
      box-sizing: border-box;
      border: 1px solid var(--line);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: var(--label-size);
      line-height: 1;
      user-select: none;
      cursor: pointer;
    }

    .grave:hover {
      background: rgba(34, 150, 243, 0.06);
      outline: 2px solid rgba(34, 150, 243, 0.12);
    }

    .plot-label {
      position: absolute;
      top: -14px;
      left: 50%;
      transform: translateX(-50%);
      background: var(--bg);
      padding: 0 6px;
      font-size: 12px;
      font-weight: 700;
      color: var(--dark);
      white-space: nowrap;
    }

    .plot-label::before,
    .plot-label::after {
      content: "";
      position: absolute;
      top: 50%;
      width: 36px;
      height: 1px;
      background: var(--dark);
      transform: translateY(-50%);
    }

    .plot-label::before {
      right: 100%;
      margin-right: 8px;
    }

    .plot-label::after {
      left: 100%;
      margin-left: 8px;
    }

    .controls {
      position: fixed;
      top: 18px;
      right: 18px;
      z-index: 9999;
      display: flex;
      flex-direction: column;
      gap: 6px;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 6px 18px rgba(0, 0, 0, 0.12);
    }

    .controls button {
      border: 0;
      background: #fff;
      padding: 8px 12px;
      font-size: 16px;
      cursor: pointer;
      min-width: 44px;
    }

    .controls button:active {
      transform: translateY(1px);
    }

    .toast {
      position: fixed;
      left: 50%;
      bottom: 26px;
      transform: translateX(-50%);
      background: rgba(0, 0, 0, 0.8);
      color: #fff;
      padding: 8px 12px;
      border-radius: 6px;
      font-size: 13px;
      z-index: 10000;
      opacity: 0;
      transition: opacity .18s;
    }

    .grv{
      background-color: white;
      font-weight: bold;
    }
    .map{
      background-color: yellowgreen;
    }
    
    .plot{
      background-color: green;
    }

    :root {
      --plot-width: calc(var(--cell-size) * 8 + 12px);
      --plot-height: calc(var(--cell-size) * 2 + 12px);
    }
    .viewport{
      background-color: gray;
    }

    @media (max-width:900px) {
      :root {
        --cell-size: 14px;
        --quadrant-gap: 60px;
        --plot-gap: 8px;
        --paper-padding: 12px;
      }
    }
  </style>
</head>

<body>
  <div class="stage">
    <div class="paper">
      <div class="viewport" id="viewport">
        <div class="map" id="map"></div>
      </div>
    </div>
  </div>

  <div class="controls" aria-hidden="true">
    <button id="zoomIn" title="Zoom In">＋</button>
    <button id="zoomOut" title="Zoom Out">−</button>
    <button id="zoomReset" title="Reset Zoom">Reset</button>
  </div>

  <div id="toast" class="toast" role="status" aria-live="polite"></div>

  <script>
    const config = {
      plotsPerQuadrantCols: 5,
      plotsPerQuadrantRows: 7,
      gravesCols: 8,
      gravesRows: 2,
      quadrantGap: 80,
      plotGap: 10,
      cellSize: parseInt(getComputedStyle(document.documentElement).getPropertyValue('--cell-size')) || 18,
      plotPaddingApprox: 12
    };

    const plotWidth = config.cellSize * config.gravesCols + config.plotPaddingApprox + 5;
    const plotHeight = config.cellSize * config.gravesRows + config.plotPaddingApprox;

    document.documentElement.style.setProperty('--plot-width', plotWidth + 'px');
    document.documentElement.style.setProperty('--plot-height', plotHeight + 'px');
    document.documentElement.style.setProperty('--quadrant-gap', config.quadrantGap + 'px');
    document.documentElement.style.setProperty('--plot-gap', config.plotGap + 'px');

    const mapEl = document.getElementById('map');
    const viewport = document.getElementById('viewport');

    const totalPlotsPerSideCols = config.plotsPerQuadrantCols * 2;
    const totalPlotsPerSideRows = config.plotsPerQuadrantRows * 2;
    const mapWidth = totalPlotsPerSideCols * plotWidth + config.quadrantGap + ((totalPlotsPerSideCols - 2) * config.plotGap);
    const mapHeight = totalPlotsPerSideRows * plotHeight + config.quadrantGap + ((totalPlotsPerSideRows - 2) * config.plotGap);

    mapEl.style.width = mapWidth + 'px';
    mapEl.style.height = mapHeight + 'px';

    const crossV = document.createElement('div');
    crossV.className = 'cross-vertical';
    crossV.style.background = "green";
    crossV.style.marginLeft = "4px";
    crossV.style.left = ((mapWidth - config.quadrantGap) / 2) + 'px';
    crossV.style.height = mapHeight + 'px';
    crossV.style.top = '0px';
    mapEl.appendChild(crossV);

    const crossH = document.createElement('div');
    crossH.className = 'cross-horizontal';
    crossH.style.background = "green";
    crossH.style.marginLeft = "4px";
    crossH.style.top = ((mapHeight - config.quadrantGap) / 2) + 'px';
    crossH.style.width = mapWidth + 'px';
    crossH.style.left = '0px';
    mapEl.appendChild(crossH);

    const roundSize = Math.round(config.quadrantGap * 0.7);
    const round = document.createElement('div');
    round.className = 'roundabout';
    round.style.width = roundSize + 'px';
    round.style.height = roundSize + 'px';
    round.style.left = ((mapWidth - roundSize) / 2) + 'px';
    round.style.top = ((mapHeight - roundSize) / 2) + 'px';
    mapEl.appendChild(round);

    const quadCols = config.plotsPerQuadrantCols;
    const quadRows = config.plotsPerQuadrantRows;

    function createPlotElement(plotIndex) {
      const plot = document.createElement('div');
      plot.className = 'plot';
      plot.dataset.plot = plotIndex;

      const pLabel = document.createElement('div');
      pLabel.className = 'plot-label';
      pLabel.textContent = '#' + plotIndex;
      plot.appendChild(pLabel);

      const labels = [];
      for (let row = 0; row < config.gravesRows; row++) {
        for (let col = 0; col < config.gravesCols; col++) {
          let group = '';
          let idx = (col % 4) + 1;
          if (row === 0) group = (col < 4) ? 'A' : 'B';
          else group = (col < 4) ? 'C' : 'D';
          labels.push(group + idx);
        }
      }

      const frag = document.createDocumentFragment();
      for (const lab of labels) {
        const g = document.createElement('span');
        g.className = 'grave grv';
        g.dataset.grave = lab;
        g.setAttribute("plot", plot.getAttribute("data-plot"));
        g.textContent = lab;
        frag.appendChild(g);
      }
      plot.appendChild(frag);
      return plot;
    }

    function placeQuadrants() {
      let plotCounter = 1;
      const startLeft = 0;
      const startTop = 0;
      const quadPositions = [{
          name: 'tl',
          x: startLeft,
          y: startTop
        },
        {
          name: 'tr',
          x: startLeft + (quadCols * plotWidth) + config.quadrantGap + (quadCols * config.plotGap),
          y: startTop
        },
        {
          name: 'bl',
          x: startLeft,
          y: startTop + (quadRows * plotHeight) + config.quadrantGap + (quadRows * config.plotGap)
        },
        {
          name: 'br',
          x: startLeft + (quadCols * plotWidth) + config.quadrantGap + (quadCols * config.plotGap),
          y: startTop + (quadRows * plotHeight) + config.quadrantGap + (quadRows * config.plotGap)
        }
      ];

      for (const qp of quadPositions) {
        const qWrap = document.createElement('div');
        qWrap.className = 'quadrant';
        qWrap.style.left = qp.x + 'px';
        qWrap.style.top = qp.y + 'px';
        qWrap.style.width = (quadCols * plotWidth + (quadCols - 1) * config.plotGap) + 'px';
        qWrap.style.height = (quadRows * plotHeight + (quadRows - 1) * config.plotGap) + 'px';
        for (let r = 0; r < quadRows; r++) {
          for (let c = 0; c < quadCols; c++) {
            const plot = createPlotElement(plotCounter);
            qWrap.appendChild(plot);
            plotCounter++;
          }
        }
        mapEl.appendChild(qWrap);
      }
    }
    placeQuadrants();

    mapEl.addEventListener("click", (e) => {
      const grave = e.target.closest(".grv");
      if (!grave) return; // clicked outside a grave

      const plotId = grave.getAttribute("plot");
      const graveId = grave.dataset.grave;

      alert(`Clicked on Plot #${plotId}, Grave ${graveId}`);
      //showToast(`Clicked on Plot #${plotId}, Grave ${graveId}`);
    });

    const toast = document.getElementById('toast');
    let toastTimer = null;


    function showToast(text, ms = 1400) {
      toast.textContent = text;
      toast.style.opacity = 1;
      if (toastTimer) clearTimeout(toastTimer);
      toastTimer = setTimeout(() => {
        toast.style.opacity = 0;
      }, ms);
    }

    /* Zoom & pan code unchanged ... */
    let scale = 0.6;
    let translate = {
      x: 0,
      y: 0
    };
    const minScale = 0.2;
    const maxScale = 3;
    const step = 0.3;

    const zoomInBtn = document.getElementById('zoomIn');
    const zoomOutBtn = document.getElementById('zoomOut');
    const zoomResetBtn = document.getElementById('zoomReset');

    function applyTransform() {
      mapEl.style.transform = `translate(${translate.x}px, ${translate.y}px) scale(${scale})`;
      //console.log(`translate(${translate.x}px, ${translate.y}px) scale(${scale})`);
    }

    function applyDefaultTransform() {
      mapEl.style.transform = `translate(160.60003662109375px, 71.80001831054688px) scale(0.6)`;
        //console.log('daas');
    }

    zoomInBtn.addEventListener('click', () => {
      scale = Math.min(maxScale, +(scale + step).toFixed(4));
      applyTransform();
    });
    zoomOutBtn.addEventListener('click', () => {
      scale = Math.max(minScale, +(scale - step).toFixed(4));
      applyTransform();
    });
    zoomResetBtn.addEventListener('click', () => {
      scale = 1;
      translate = {
        x: 0,
        y: 0
      };
      applyTransform();
    });

    viewport.addEventListener('wheel', (ev) => {
      if (ev.ctrlKey) {
        ev.preventDefault();
        const delta = ev.deltaY;
        const mx = ev.clientX - viewport.getBoundingClientRect().left;
        const my = ev.clientY - viewport.getBoundingClientRect().top;
        const prevScale = scale;
        if (delta < 0) scale = Math.min(maxScale, +(scale + step).toFixed(4));
        else scale = Math.max(minScale, +(scale - step).toFixed(4));
        const ratio = scale / prevScale;
        translate.x = mx - ratio * (mx - translate.x);
        translate.y = my - ratio * (my - translate.y);
        applyTransform();
      }
    }, {
      passive: false
    });

    let isDragging = false;
    let dragStart = {
      x: 0,
      y: 0
    };
    viewport.addEventListener('mousedown', (e) => {
      isDragging = true;
      dragStart.x = e.clientX - translate.x;
      dragStart.y = e.clientY - translate.y;
      viewport.setPointerCapture(e.pointerId);
      viewport.style.cursor = 'grabbing';
    });
    viewport.addEventListener('pointermove', (e) => {
      if (!isDragging) return;
      translate.x = e.clientX - dragStart.x;
      translate.y = e.clientY - dragStart.y;
      applyTransform();
    });
    viewport.addEventListener('pointerup', (e) => {
      isDragging = false;
      try {
        viewport.releasePointerCapture(e.pointerId);
      } catch (e) {}
      viewport.style.cursor = 'default';
    });
    viewport.addEventListener('pointercancel', () => {
      isDragging = false;
      viewport.style.cursor = 'default';
    });

    function centerMap() {
      const vpRect = viewport.getBoundingClientRect();
      const mapCenterX = mapWidth / 2;
      const mapCenterY = mapHeight / 2;
      translate.x = (vpRect.width / 2) - mapCenterX;
      translate.y = (vpRect.height / 2) - mapCenterY;
      applyDefaultTransform();
    }
    window.addEventListener('load', centerMap);
    window.addEventListener('resize', centerMap);

    window.addEventListener('keydown', (e) => {
      if (e.key === '=' || e.key === '+') {
        scale = Math.min(maxScale, +(scale + step).toFixed(4));
        applyTransform();
      }
      if (e.key === '-') {
        scale = Math.max(minScale, +(scale - step).toFixed(4));
        applyTransform();
      }
      if (e.key === '0') {
        scale = 1;
        translate = {
          x: 0,
          y: 0
        };
        applyTransform();
      }
      const panStep = 16;
      if (e.key === 'ArrowLeft') {
        translate.x += panStep;
        applyTransform();
      }
      if (e.key === 'ArrowRight') {
        translate.x -= panStep;
        applyTransform();
      }
      if (e.key === 'ArrowUp') {
        translate.y += panStep;
        applyTransform();
      }
      if (e.key === 'ArrowDown') {
        translate.y -= panStep;
        applyTransform();
      }
    });

  </script>
</body>

</html>