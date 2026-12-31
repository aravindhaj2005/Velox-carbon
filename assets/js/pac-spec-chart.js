/**
 * Dynamic Technical Specification Range Chart for Powdered Activated Carbon (PAC).
 * Reads directly from the DOM specification table (#pacSpecTable) so values stay
 * synchronized with zero duplicated data.
 */
document.addEventListener("DOMContentLoaded", function () {
  const chartWrap = document.getElementById("pacRangeChart");
  const chartBody = document.getElementById("pacRangeChartBody");
  if (!chartWrap || !chartBody) return;

  const tableId = chartWrap.dataset.sourceTable || "pacSpecTable";
  const table = document.getElementById(tableId);
  if (!table) return;

  const rows = Array.from(table.querySelectorAll("tbody tr"));
  if (rows.length === 0) return;

  const groups = {
    range: [],
    limit: [],
    mesh: [],
  };

  rows.forEach(function (tr) {
    const cells = tr.querySelectorAll("td");
    if (cells.length < 3) return;

    const name = cells[0].textContent.trim();
    const specText = cells[1].textContent.trim();
    const method = cells[2].textContent.trim();

    // 1. Range-based specification (e.g. "900 – 1150 mg/g")
    const rangeMatch = specText.match(/(\d+(?:\.\d+)?)\s*[–-]\s*(\d+(?:\.\d+)?)\s*(.+)?/);
    if (rangeMatch) {
      const min = parseFloat(rangeMatch[1]);
      const max = parseFloat(rangeMatch[2]);
      const unit = (rangeMatch[3] || "").trim();
      const span = max - min;
      const pad = Math.max(span * 0.45, max * 0.12);
      const axisMin = Math.max(0, Math.floor((min - pad) / 20) * 20);
      const axisMax = Math.ceil((max + pad) / 20) * 20;

      groups.range.push({
        name,
        specText,
        method,
        min,
        max,
        unit,
        axisMin,
        axisMax,
      });
      return;
    }

    // 2. Maximum allowable limit specification (e.g. "≤ 5.0%")
    const limitMatch = specText.match(/≤\s*(\d+(?:\.\d+)?)\s*(%|[a-zA-Z/]+)?/);
    if (limitMatch) {
      const limit = parseFloat(limitMatch[1]);
      const unit = (limitMatch[2] || "%").trim();
      const axisMax = limit <= 3 ? 5 : 10;

      groups.limit.push({
        name,
        specText,
        method,
        limit,
        unit,
        axisMax,
      });
      return;
    }

    // 3. Particle size specification in whole mm (e.g. "2 mm") or legacy mesh
    const mmMatch = specText.match(/(\d+)\s*mm/i);
    if (mmMatch) {
      const mmVal = parseInt(mmMatch[1], 10);
      const axisMax = Math.max(5, mmVal + 2);
      groups.mesh.push({
        name,
        specText,
        method,
        mmVal,
        axisMax,
        isMm: true,
      });
    } else {
      const meshPctMatch = specText.match(/(\d+(?:\.\d+)?)%/);
      const pct = meshPctMatch ? parseFloat(meshPctMatch[1]) : 95;
      groups.mesh.push({
        name,
        specText,
        method,
        pct,
        isMm: false,
      });
    }
  });

  function esc(str) {
    return String(str)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;");
  }

  let html = "";

  // Group A: Adsorption Capacity Ranges (mg/g)
  if (groups.range.length > 0) {
    html += '<div class="vc-pac-group">';
    html += '<div class="vc-pac-group-label">Adsorption Capacity Ranges (Independent Axes)</div>';
    groups.range.forEach(function (item) {
      const total = item.axisMax - item.axisMin || 1;
      const leftPct = ((item.min - item.axisMin) / total) * 100;
      const widthPct = ((item.max - item.axisMin) / total) * 100;
      const midAxis = Math.round((item.axisMin + item.axisMax) / 2);

      html += `
        <div class="vc-pac-row">
          <div class="vc-pac-meta">
            <strong>${esc(item.name)}</strong>
            <span>${esc(item.method)}</span>
          </div>
          <div class="vc-pac-track-col">
            <div class="vc-pac-grid-track">
              <span class="vc-pac-gridline" style="left: 0%"></span>
              <span class="vc-pac-gridline" style="left: 25%"></span>
              <span class="vc-pac-gridline" style="left: 50%"></span>
              <span class="vc-pac-gridline" style="left: 75%"></span>
              <span class="vc-pac-gridline" style="left: 100%"></span>
              <div class="vc-pac-bar is-range" data-left="${leftPct.toFixed(2)}%" data-width="${widthPct.toFixed(2)}%" style="left: ${leftPct.toFixed(2)}%; width: 0%;">
                <span class="vc-pac-pin is-min"><em>Min ${item.min}</em></span>
                <span class="vc-pac-pin is-max"><em>Max ${item.max}</em></span>
              </div>
            </div>
            <div class="vc-pac-axis">
              <span>${item.axisMin} ${esc(item.unit)}</span>
              <span>${midAxis} ${esc(item.unit)}</span>
              <span>${item.axisMax} ${esc(item.unit)}</span>
            </div>
          </div>
          <div class="vc-pac-val">${esc(item.specText)}</div>
        </div>
      `;
    });
    html += "</div>";
  }

  // Group B: Maximum Allowable Limits (%)
  if (groups.limit.length > 0) {
    html += '<div class="vc-pac-group">';
    html += '<div class="vc-pac-group-label">Maximum Allowable Limits (%)</div>';
    groups.limit.forEach(function (item) {
      const widthPct = (item.limit / item.axisMax) * 100;
      const midAxis = (item.axisMax / 2).toFixed(1).replace(/\.0$/, "");

      html += `
        <div class="vc-pac-row">
          <div class="vc-pac-meta">
            <strong>${esc(item.name)}</strong>
            <span>${esc(item.method)}</span>
          </div>
          <div class="vc-pac-track-col">
            <div class="vc-pac-grid-track">
              <span class="vc-pac-gridline" style="left: 0%"></span>
              <span class="vc-pac-gridline" style="left: 25%"></span>
              <span class="vc-pac-gridline" style="left: 50%"></span>
              <span class="vc-pac-gridline" style="left: 75%"></span>
              <span class="vc-pac-gridline" style="left: 100%"></span>
              <div class="vc-pac-bar is-limit" data-left="0%" data-width="${widthPct.toFixed(2)}%" style="left: 0%; width: 0%;">
                <span class="vc-pac-limit-mark"><em>Max ${item.limit}${esc(item.unit)}</em></span>
              </div>
            </div>
            <div class="vc-pac-axis">
              <span>0${esc(item.unit)}</span>
              <span>${midAxis}${esc(item.unit)}</span>
              <span>${item.axisMax}${esc(item.unit)}</span>
            </div>
          </div>
          <div class="vc-pac-val">${esc(item.specText)}</div>
        </div>
      `;
    });
    html += "</div>";
  }

  // Group C: Particle Size (mm)
  if (groups.mesh.length > 0) {
    html += '<div class="vc-pac-group">';
    html += '<div class="vc-pac-group-label">Particle Size (mm)</div>';
    groups.mesh.forEach(function (item) {
      if (item.isMm) {
        const widthPct = (item.mmVal / item.axisMax) * 100;
        const midAxis = Math.round(item.axisMax / 2);
        html += `
        <div class="vc-pac-row">
          <div class="vc-pac-meta">
            <strong>${esc(item.name)}</strong>
            <span>${esc(item.method)}</span>
          </div>
          <div class="vc-pac-track-col">
            <div class="vc-pac-grid-track">
              <span class="vc-pac-gridline" style="left: 0%"></span>
              <span class="vc-pac-gridline" style="left: 25%"></span>
              <span class="vc-pac-gridline" style="left: 50%"></span>
              <span class="vc-pac-gridline" style="left: 75%"></span>
              <span class="vc-pac-gridline" style="left: 100%"></span>
              <div class="vc-pac-bar is-mesh" data-left="0%" data-width="${widthPct.toFixed(2)}%" style="left: 0%; width: 0%;">
                <span class="vc-pac-limit-mark"><em>${item.mmVal} mm</em></span>
              </div>
            </div>
            <div class="vc-pac-axis">
              <span>0 mm</span>
              <span>${midAxis} mm</span>
              <span>${item.axisMax} mm</span>
            </div>
          </div>
          <div class="vc-pac-val">${esc(item.specText)}</div>
        </div>
      `;
      } else {
        html += `
        <div class="vc-pac-row">
          <div class="vc-pac-meta">
            <strong>${esc(item.name)}</strong>
            <span>${esc(item.method)}</span>
          </div>
          <div class="vc-pac-track-col">
            <div class="vc-pac-grid-track">
              <span class="vc-pac-gridline" style="left: 0%"></span>
              <span class="vc-pac-gridline" style="left: 25%"></span>
              <span class="vc-pac-gridline" style="left: 50%"></span>
              <span class="vc-pac-gridline" style="left: 75%"></span>
              <span class="vc-pac-gridline" style="left: 100%"></span>
              <div class="vc-pac-bar is-mesh" data-left="0%" data-width="${item.pct}%" style="left: 0%; width: 0%;">
                <span class="vc-pac-limit-mark"><em>${item.pct}% Passing</em></span>
              </div>
            </div>
            <div class="vc-pac-axis">
              <span>0%</span>
              <span>50%</span>
              <span>100%</span>
            </div>
          </div>
          <div class="vc-pac-val">${esc(item.specText)}</div>
        </div>
      `;
      }
    });
    html += "</div>";
  }

  chartBody.innerHTML = html;

  const animateBars = function () {
    chartBody.querySelectorAll(".vc-pac-bar").forEach(function (bar) {
      bar.style.width = bar.dataset.width || "0%";
    });
  };

  if (
    "IntersectionObserver" in window &&
    !window.matchMedia("(prefers-reduced-motion: reduce)").matches
  ) {
    const observer = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            requestAnimationFrame(animateBars);
            observer.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.15 }
    );
    observer.observe(chartWrap);
  } else {
    animateBars();
  }
});
