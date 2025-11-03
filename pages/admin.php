<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Angels</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        :root {
            --cell-size: 54px;
            --grave-gap: 2px;
            --plot-gap: 20px;
            --plot-border: 2px;
            --quadrant-gap: 100px;
            --paper-padding: 20px;
            --label-size: 10px;
            --bg: #ffffff;
            --line: #cfcfcf;
            --dark: #333;
            --cell-width: 54px;
            /* controls grave width */
            --cell-height: 70px;
            /* controls grave height */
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

        .mapview {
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
            font-size: 17px;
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
            grid-template-columns: repeat(8, var(--cell-width));
            grid-template-rows: repeat(2, var(--cell-height));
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
            padding: 0 16px;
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

        .grv {
            font-weight: bold;
            height: 100%;
            border: solid 1px white;
            text-align: center;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 3px;
            font-size: 18px;
        }

        .mapview {
            background-color: burlywood;
        }

        .plot {
            background-color: green;
        }

        :root {
            --plot-width: calc(var(--cell-size) * 8 + 12px);
            --plot-height: calc(var(--cell-size) * 2 + 12px);
        }

        .viewport {
            background-color: #d8d8d8;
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
    <div align='center'>
        <h3>ADMIN - MANAGE</h3>
    </div>
    <div class="modal fade" id="myModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Plot <span id="PLOTLBL"></span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="updateplot">
                    <div class="modal-body">

                        <div class="form-group">
                            <label for="">Plot #:</label>
                            <input type="text" class="form-control" id="plotname" name="plotname">
                        </div>
                        <div class="form-group">
                            <label for="">Latitude #:</label>
                            <input type="text" class="form-control" id="lat" name="lat">
                        </div>
                        <div class="form-group">
                            <label for="">Longitude #:</label>
                            <input type="text" class="form-control" id="long" name="long">
                        </div>
                        <div class="form-group" style="padding: 20px 0px;color:blue; cursor:pointer;">
                            <span id="locate"><i class="fas fa-map-marker-alt"></i> Locate this plot</span>
                        </div>
                        <div class="form-group">
                            <label for="">Status:</label>
                            <select name="status" id="status" class="form-control">
                                <option value="1">ENABLE</option>
                                <option value="11">DISABLE</option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="locationmodal" style="z-index: 9999999;" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Plot locator</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <iframe id="iframe"
                        src=""
                        width="100%"
                        height="450"
                        style="border:0">
                    </iframe>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="grvmodal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Grave for Plot #<span id="PLOTLBL1"></span> </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="updategrv">
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="">Grave:</label>
                            <input type="text" class="form-control" value="" id="gravename" name="gravename">
                        </div>
                        <div class="form-group">
                            <label for="">Service type: </label>
                            <select name="services" id="services" class="form-control"></select>
                        </div>
                        <div class="form-group">
                            <label for="">Price:</label>
                            <input type="text" class="form-control" value="" id="price" name="price">
                        </div>
                        <div class="form-group">
                            <label for="">Downpayment:</label>
                            <input type="text" class="form-control" value="" id="dp" name="dp">
                        </div>
                        <div class='form-group' style="padding: 10px 0px;">
                            <table border="1">
                                <thead>
                                    <th>years</th>
                                    <th>price</th>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1 year</td>
                                        <td id="year1"></td>
                                    </tr>
                                    <tr>
                                        <td>2 years</td>
                                        <td id="year2"></td>
                                    </tr>
                                    <tr>
                                        <td>3 years</td>
                                        <td id="year3"></td>
                                    </tr>
                                    <tr>
                                        <td>4 years</td>
                                        <td id="year4"></td>
                                    </tr>
                                    <tr>
                                        <td>5 years</td>
                                        <td id="year5"></td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                        <div class="form-group">
                            <label for="">longitude:</label>
                            <input type="text" class="form-control" value="" id="f_long" name="long">
                        </div>
                        <div class="form-group">
                            <label for="">latitude:</label>
                            <input type="text" class="form-control" value="" id="f_lat" name="lat">
                        </div>
                        <div class="form-group" style="padding: 20px 0px;color:blue; cursor:pointer;">
                            <span id="locate1"><i class="fas fa-map-marker-alt"></i> Locate this grave</span>
                        </div>
                        <div class="form-group">
                            <label for="">Status:</label>
                            <select name="grvstatus" id="grvstatus" class="form-control">
                                <option value="1">ENABLE</option>
                                <option value="11">DISABLE</option>
                            </select>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="stage">
        <div class="paper">
            <div class="viewport" id="viewport">
                <div class="mapview" id="mapview"></div>
            </div>
        </div>
    </div>

    <div class="controls" aria-hidden="true">
        <button id="zoomIn" title="Zoom In">＋</button>
        <button id="zoomOut" title="Zoom Out">−</button>
        <button id="zoomReset" title="Reset Zoom">Reset</button>
    </div>

    <div id="toast" class="toast" role="status" aria-live="polite"></div>

    <script type="module" src="assets/tyrux/index.js"></script>
    <script type="module" src="assets/ctr/twal.js"></script>
    <script type="module" src="assets/ctr/ctr.js"></script>
    <script src="assets/ctr/loading.js"></script>
    <style>
        tr {
            border: solid 1px gray;
        }

        table {
            width: 100%;
        }
    </style>
    <script>
        LOADING.load(true);

        const myModalEl = document.getElementById('myModal');
        const grvmodalP = document.getElementById("grvmodal")


        const PlotNameModal = new bootstrap.Modal(myModalEl);
        const grvmodal = new bootstrap.Modal(grvmodalP);
        const config = {
            plotsPerQuadrantCols: 5,
            plotsPerQuadrantRows: 7,
            gravesCols: 8,
            gravesRows: 2,
            quadrantGap: 80,
            plotGap: 10,
            cellWidth: parseInt(getComputedStyle(document.documentElement).getPropertyValue('--cell-width')) || 18,
            cellHeight: parseInt(getComputedStyle(document.documentElement).getPropertyValue('--cell-height')) || 18,
            plotPaddingApprox: 12
        };

        const plotWidth = config.cellWidth * config.gravesCols + config.plotPaddingApprox + 5;
        const plotHeight = config.cellHeight * config.gravesRows + config.plotPaddingApprox;

        document.documentElement.style.setProperty('--plot-width', plotWidth + 'px');
        document.documentElement.style.setProperty('--plot-height', plotHeight + 'px');

        document.documentElement.style.setProperty('--quadrant-gap', config.quadrantGap + 'px');
        document.documentElement.style.setProperty('--plot-gap', config.plotGap + 'px');

        const mapEl = document.getElementById('mapview');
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
            pLabel.setAttribute("plnum", plotIndex);
            pLabel.setAttribute("id", "label" + plotIndex);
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
            if (!grave) return;

            const plotId = grave.getAttribute("plot");
            const graveId = grave.dataset.grave;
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
        }

        function applyDefaultTransform() {
            mapEl.style.transform = `translate(302.45336685180655px, 99.30584513346355px) scale(0.2)`;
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

<script>
    addEventListener("DOMContentLoaded", () => {


        function zoomDefault(destLat, destLng, zoom = 14) {
    return new Promise((resolve, reject) => {
        if (!navigator.geolocation) {
            reject("Geolocation not supported by your browser");
        } else {
            navigator.geolocation.getCurrentPosition(
                position => {
                    const startLat = position.coords.latitude;
                    const startLng = position.coords.longitude;

                    // Open OSM viewer centered between start and destination
                    const midLat = (startLat + destLat) / 2;
                    const midLng = (startLng + destLng) / 2;

                    const url = `https://www.openstreetmap.org/?mlat=${destLat}&mlon=${destLng}&zoom=${zoom}#map=${zoom}/${midLat}/${midLng}`;
                    resolve(url);
                },
                err => {
                    console.warn("GPS not available, using default start location.");
                    const defaultStartLat = 10.1773737;
                    const defaultStartLng = 122.9143407;
                    const midLat = (defaultStartLat + destLat) / 2;
                    const midLng = (defaultStartLng + destLng) / 2;

                    const url = `https://www.openstreetmap.org/?mlat=${destLat}&mlon=${destLng}&zoom=${zoom}#map=${zoom}/${midLat}/${midLng}`;
                    resolve(url);
                }
            );
        }
    });
}



        let locmodal = new bootstrap.Modal(document.getElementById("locationmodal"));

        tyrax.post({
            url: "getservices",
            response: (send) => {
                CTR.set_html("#services", ``);
                if (send.code == 200) {
                    let data = send.data;
                    data.forEach(column => {
                        CTR.add_html("#services", `<option value='${column.id}'>${column.type}</option>`);
                    });
                }
            }
        });

        function settleGRV(grv) {
            return new Promise((resolve, reject) => {
                let plot = grv.getAttribute("plot");
                let grave = grv.getAttribute("data-grave");
                tyrax.post({
                    url: "checkgrave3",
                    request: {
                        plot: plot,
                        grave: grave,
                    },
                    response: (send) => {
                        if (send.code == 200) {
                            resolve({
                                name: send.name,
                                code: 1,
                                data: send.data,
                                plot: send.plot
                            });
                        } else {
                            resolve({
                                code: 0
                            });
                        }
                    },
                    error: (err) => {
                        reject(1);
                    }
                })
            });
        }

        function settle(element, $pltnum) {
            return new Promise((resolve, reject) => {
                tyrax.post({
                    url: "findplot3.php",
                    request: {
                        num: $pltnum
                    },
                    response: (send) => {
                        let pltstat = send?.data?.status;
                        let plbl = element.querySelector("#label" + $pltnum);
                        let grv = element.querySelectorAll(".grv");
                        plbl.style.cursor = "pointer";
                        plbl.style.background = "black";
                        plbl.style.color = "white";

                        if (send.code == 300) {
                            element.style.background = "gray";
                            plbl.addEventListener("click", () => {
                                $pnum = plbl.getAttribute("plnum");
                                twal.ask("Do you want to enable this plot?").then((click) => {
                                    if (click.confirm) {
                                        tyrax.post({
                                            url: "enableplot3",
                                            request: {
                                                plot: $pltnum
                                            },
                                            response: (send) => {
                                                if (send.code == 200) {
                                                    twal.ok(send.message).then(() => location.reload());
                                                }
                                            }
                                        })
                                    }
                                });
                            });
                        }
                        if (send.code == 200) {
                            let plong = send?.data?.latitude ?? "";
                            let plat = send?.data?.longitude ?? "";
                            let newname = send.data.plot;
                            plbl.style.background = "white";
                            plbl.style.color = "black";
                            plbl.style.fontWeight = "bold";

                            plbl.textContent = "#" + newname;
                            plbl.setAttribute("labelname", newname);
                            element.style.background = "green";
                            if (pltstat == 0) {
                                plbl.style.background = "black";
                                plbl.style.color = "white";
                            }

                            plbl.addEventListener("click", () => {
                                plotname.value = newname;
                                lat.value = plat;
                                long.value = plong;
                                $cid = plbl.getAttribute("plnum");
                                localStorage.setItem("plotid", $cid);
                                PlotNameModal.show();
                            });
                        }

                        grv.forEach(async (grvelm) => {
                            let grdata = grvelm.getAttribute("data-grave");
                            grvelm.setAttribute("atr", "P*" + $pltnum + "*" + grdata)
                            grvelm.setAttribute("plname", send.data.plot);
                            let grvplot = grvelm.getAttribute("plot");
                            if (send.code == 300) {
                                grvelm.addEventListener("click", () => {
                                    twal.ask({
                                        text: "Plot is disabled, do you want to enable it?",
                                        icon: "error"
                                    }).then((click) => {
                                        if (click.confirm) {
                                            document.querySelector("#label" + grvelm.getAttribute("plot")).click();
                                        }
                                    });
                                });
                            }
                            if (send.code == 200) {
                                grvelm.style.color = "white";
                                let cg = await settleGRV(grvelm);
                                let check = cg['code'];
                                let data = cg['data'];
                                let dbplot = cg?.plot ?? {};
                                let dbstat = dbplot?.status ?? 1;
                                if (check == "0") {
                                    grvelm.style.background = "brown";
                                    grvelm.style.color = "white";
                                } else {
                                    let sts = data?.status ?? 1;

                                    grvelm.textContent = cg['name'];
                                    grvelm.style.background = "green";

                                    if (sts == 0) {
                                        grvelm.style.background = "black";
                                    }
                                }
                                grvelm.addEventListener("click", () => {
                                    document.getElementById("PLOTLBL1").innerHTML = send.data.plot;
                                    localStorage.setItem("selgrave", grvelm.getAttribute("atr"));
                                    gravename.value = grvelm.textContent;
                                    price.value = data?.price ?? "";
                                    dp.value = data?.dp ?? "";
                                    services.value = data?.service ?? 1;
                                    console.log(data);
                                    document.querySelector("#f_long").value = data?.longitude ?? "0";
                                    document.querySelector("#f_lat").value = data?.latitude ?? "0";
                                    //long.value = data.longitude ?? "0";
                                    //lat.value = data.latitude ?? "0";
                                    grvmodal.show();
                                    displayPriceList();
                                });
                            }
                        });
                        resolve(1);
                    },
                    error: (error) => {
                        reject(1);
                    }
                });
            });
        }

        $plt = document.querySelectorAll(".plot");
        $plt.forEach(async (element) => {
            $pltnum = element.getAttribute("data-plot");
            await settle(element, $pltnum);

        });
        setTimeout(() => LOADING.load(false), 4000);

        CTR.submit("#updateplot", (data) => {
            tyrax.post({
                url: "updateplot3.php&id=" + localStorage.getItem("plotid"),
                request: data,
                response: (send) => {
                    if (send.code == 200) {
                        twal.ok("Plot updated").then(() => location.reload());
                    }
                }
            })
        });

        CTR.submit("#updategrv", (data) => {
            tyrax.post({
                url: "updategrave3.php&id=" + localStorage.getItem("selgrave"),
                request: data,
                response: (send) => {
                    if (send.code == 404) {
                        twal.err(send.message);
                    }
                    if (send.code == 200) {
                        twal.ok(send.message).then(() => location.reload());
                    }
                }

            })
        });

        CTR.click("#locate", async () => {
            LOADING.load(true);
            let latitude = lat.value ?? null;
            let longitude = long.value ?? null;
            if (!latitude || !longitude) {
                LOADING.load(false);
                twal.err("Please fill latitude and longitude field");
                return;
            }
            let src = await zoomDefault(latitude, longitude);
            iframe.src = src;
            LOADING.load(false);
            locmodal.show();
        });

        CTR.click("#locate1", async () => {
            LOADING.load(true);
            let latitude = f_lat.value ?? null;
            let longitude = f_long.value ?? null;
            if (!latitude || !longitude) {
                LOADING.load(false);
                twal.err("Please fill latitude and longitude field");
                return;
            }
            let src = await zoomDefault(latitude, longitude);
            iframe.src = src;
            LOADING.load(false);
            locmodal.show();
        });


        document.querySelector("#services").addEventListener("change", () => {
            displayPriceList();
        });

        function displayPriceList() {
            let s_id = document.querySelector("#services").value;
            tyrax.post({
                url: "servicedetails",
                request: {
                    id: s_id
                },
                response: (send) => {
                    if (send.code == 200) {
                        let data = send.data;
                        price.value = data.lot_price
                        dp.value = data.down_payment
                        year1.innerHTML = data.one_year
                        year2.innerHTML = data.two_years
                        year3.innerHTML = data.three_years
                        year4.innerHTML = data.four_years
                        year5.innerHTML = data.five_years
                    }
                }
            });
        }

    });
</script>