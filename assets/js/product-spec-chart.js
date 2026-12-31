/**
 * Reusable Technical Specification Profile Chart for individual product pages.
 * Reads strictly from its own page's DOM table (via data-source-table) and
 * renders every row in the exact 1-to-1 sequence of the table.
 */
document.addEventListener("DOMContentLoaded", function () {
  const chartWraps = document.querySelectorAll(".vc-pac-chart-wrap[data-source-table], .vc-pac-chart-wrap[data-specs]");
  if (chartWraps.length === 0) return;

  function esc(str) {
    return String(str)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;");
  }

  function formatAxisNum(num) {
    if (Number.isInteger(num)) return String(num);
    return Number(num.toFixed(2)).toString();
  }

  function renderGridlines() {
    return (
      '<span class="vc-pac-gridline" style="left: 0%"></span>' +
      '<span class="vc-pac-gridline" style="left: 25%"></span>' +
      '<span class="vc-pac-gridline" style="left: 50%"></span>' +
      '<span class="vc-pac-gridline" style="left: 75%"></span>' +
      '<span class="vc-pac-gridline" style="left: 100%"></span>'
    );
  }

  chartWraps.forEach(function (chartWrap) {
    const chartBody = chartWrap.querySelector(".vc-pac-chart-body");
    if (!chartBody) return;

    let rowsData = [];
    if (chartWrap.dataset.specs) {
      try {
        rowsData = JSON.parse(chartWrap.dataset.specs);
      } catch (e) {
        rowsData = [];
      }
    } else if (chartWrap.dataset.sourceTable) {
      const table = document.getElementById(chartWrap.dataset.sourceTable);
      if (table) {
        rowsData = Array.from(table.querySelectorAll("tbody tr"))
          .map((tr) => Array.from(tr.querySelectorAll("td")).map((td) => td.textContent.trim()))
          .filter((cells) => cells.length >= 3);
      }
    }

    if (rowsData.length === 0) return;

    let rowsHtml = "";

    rowsData.forEach(function (cells) {
      const name = String(cells[0] || "").trim();
      const specText = String(cells[1] || "").trim();
      const method = String(cells[2] || "").trim();

      let trackHtml = "";
      let axisHtml = "";

      // 1. Range-based specification (e.g. "950 – 1150 mg/g", "0.45 – 0.54 g/cc", "55% – 70%")
      const rangeMatch = specText.match(/(\d+(?:\.\d+)?)\s*%?\s*[–-]\s*(\d+(?:\.\d+)?)\s*(%|.+)?/);
      if (rangeMatch) {
        const min = parseFloat(rangeMatch[1]);
        const max = parseFloat(rangeMatch[2]);
        let unit = (rangeMatch[3] || "").trim();
        if (!unit && specText.includes("%")) unit = "%";

        let axisMin = 0;
        let axisMax = 100;
        if (unit === "%") {
          axisMin = 0;
          axisMax = 100;
        } else if (max < 2) {
          axisMin = Math.max(0, Math.floor((min - 0.1) * 10) / 10);
          axisMax = Math.ceil((max + 0.1) * 10) / 10;
        } else {
          const span = max - min;
          const pad = Math.max(span * 0.45, max * 0.12);
          axisMin = Math.max(0, Math.floor((min - pad) / 20) * 20);
          axisMax = Math.ceil((max + pad) / 20) * 20;
        }

        const total = axisMax - axisMin || 1;
        const leftPct = ((min - axisMin) / total) * 100;
        const widthPct = ((max - min) / total) * 100;
        const midAxis = (axisMin + axisMax) / 2;
        const suffix = unit === "%" ? "%" : unit ? " " + unit : "";

        trackHtml = `
          <div class="vc-pac-bar is-range" data-width="${widthPct.toFixed(2)}%" style="left: ${leftPct.toFixed(2)}%; width: 0%;">
            <span class="vc-pac-pin is-min"><em>Min ${min}</em></span>
            <span class="vc-pac-pin is-max"><em>Max ${max}</em></span>
          </div>`;
        axisHtml = `
          <span>${formatAxisNum(axisMin)}${esc(suffix)}</span>
          <span>${formatAxisNum(midAxis)}${esc(suffix)}</span>
          <span>${formatAxisNum(axisMax)}${esc(suffix)}</span>`;
      } else {
        // 2a. Minimum allowable threshold (e.g. "≥ 95%")
        const minMatch = specText.match(/≥\s*(\d+(?:\.\d+)?)\s*(%|[a-zA-Z/]+)?/);
        // 2b. Maximum allowable threshold (e.g. "≤ 5.0%")
        const maxMatch = specText.match(/≤\s*(\d+(?:\.\d+)?)\s*(%|[a-zA-Z/]+)?/);

        if (minMatch) {
          const limit = parseFloat(minMatch[1]);
          const unit = (minMatch[2] || "%").trim();
          const axisMax = 100;
          const leftPct = (limit / axisMax) * 100;
          const widthPct = 100 - leftPct;

          trackHtml = `
            <div class="vc-pac-bar is-min" data-width="${widthPct.toFixed(2)}%" style="left: ${leftPct.toFixed(2)}%; width: 0%;">
              <span class="vc-pac-min-mark"><em>Min ${limit}${esc(unit)}</em></span>
            </div>`;
          axisHtml = `
            <span>0${esc(unit)}</span>
            <span>50${esc(unit)}</span>
            <span>100${esc(unit)}</span>`;
        } else if (maxMatch) {
          const limit = parseFloat(maxMatch[1]);
          const unit = (maxMatch[2] || "%").trim();
          const axisMax = limit <= 3 ? 5 : 10;
          const widthPct = (limit / axisMax) * 100;
          const midAxis = axisMax / 2;

          trackHtml = `
            <div class="vc-pac-bar is-limit" data-width="${widthPct.toFixed(2)}%" style="left: 0%; width: 0%;">
              <span class="vc-pac-limit-mark"><em>Max ${limit}${esc(unit)}</em></span>
            </div>`;
          axisHtml = `
            <span>0${esc(unit)}</span>
            <span>${formatAxisNum(midAxis)}${esc(unit)}</span>
            <span>${formatAxisNum(axisMax)}${esc(unit)}</span>`;
        } else {
          // 3. Whole-number mm particle size(s) (e.g. "2 mm", "1 mm, 2 mm, 4 mm", "3 mm")
          const mmMatches = Array.from(specText.matchAll(/(\d+)\s*mm/gi)).map((m) =>
            parseInt(m[1], 10)
          );
          if (mmMatches.length > 0) {
            const maxVal = Math.max.apply(null, mmMatches);
            const axisMax = Math.max(5, maxVal + 1);
            const midAxis = Math.round(axisMax / 2);

            trackHtml = mmMatches
              .map(function (v) {
                const pct = (v / axisMax) * 100;
                return `<span class="vc-pac-mm-dot" style="left: ${pct.toFixed(2)}%;"><em>${v} mm</em></span>`;
              })
              .join("");
            axisHtml = `
              <span>0 mm</span>
              <span>${midAxis} mm</span>
              <span>${axisMax} mm</span>`;
          }
        }
      }

      if (!trackHtml) return;

      rowsHtml += `
        <div class="vc-pac-row">
          <div class="vc-pac-meta">
            <strong>${esc(name)}</strong>
            <span>${esc(method)}</span>
          </div>
          <div class="vc-pac-track-col">
            <div class="vc-pac-grid-track">
              ${renderGridlines()}
              ${trackHtml}
            </div>
            <div class="vc-pac-axis">
              ${axisHtml}
            </div>
          </div>
          <div class="vc-pac-val">${esc(specText)}</div>
        </div>
      `;
    });

    chartBody.innerHTML = `<div class="vc-pac-group">${rowsHtml}</div>`;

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
});
