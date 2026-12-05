document.addEventListener('DOMContentLoaded', function () {
    const svgNS = 'http://www.w3.org/2000/svg';
    const tooltipEl = document.getElementById('gmChartTooltip');

    function polarToCartesian(r, angleDeg) {
        const rad = ((angleDeg - 90) * Math.PI) / 180;
        return {
            x: r * Math.cos(rad),
            y: r * Math.sin(rad)
        };
    }

    function createChevronSegmentPath(startDeg, endDeg, rInner, rOuter, tipDepthDeg, isSingleFullRing) {
        const rMid = (rInner + rOuter) / 2;

        if (isSingleFullRing) {
            const pOuterStart = polarToCartesian(rOuter, 0);
            const pOuterMid   = polarToCartesian(rOuter, 180);
            const pInnerStart = polarToCartesian(rInner, 0);
            const pInnerMid   = polarToCartesian(rInner, 180);

            return [
                `M ${pOuterStart.x.toFixed(2)} ${pOuterStart.y.toFixed(2)}`,
                `A ${rOuter} ${rOuter} 0 1 1 ${pOuterMid.x.toFixed(2)} ${pOuterMid.y.toFixed(2)}`,
                `A ${rOuter} ${rOuter} 0 1 1 ${pOuterStart.x.toFixed(2)} ${pOuterStart.y.toFixed(2)}`,
                `M ${pInnerStart.x.toFixed(2)} ${pInnerStart.y.toFixed(2)}`,
                `A ${rInner} ${rInner} 0 1 0 ${pInnerMid.x.toFixed(2)} ${pInnerMid.y.toFixed(2)}`,
                `A ${rInner} ${rInner} 0 1 0 ${pInnerStart.x.toFixed(2)} ${pInnerStart.y.toFixed(2)}`,
                'Z'
            ].join(' ');
        }

        const span = endDeg - startDeg;
        const safeTip = Math.min(tipDepthDeg, span * 0.28);

        const inStartOuter  = polarToCartesian(rOuter, startDeg);
        const inStartTip    = polarToCartesian(rMid, startDeg + safeTip);
        const inStartInner  = polarToCartesian(rInner, startDeg);

        const outEndInner   = polarToCartesian(rInner, endDeg);
        const outEndTip     = polarToCartesian(rMid, endDeg + safeTip);
        const outEndOuter   = polarToCartesian(rOuter, endDeg);

        const largeArc = (endDeg - (startDeg + safeTip)) > 180 ? 1 : 0;
        const largeArcInner = ((endDeg + safeTip) - startDeg) > 180 ? 1 : 0;

        return [
            `M ${inStartOuter.x.toFixed(2)} ${inStartOuter.y.toFixed(2)}`,
            `A ${rOuter} ${rOuter} 0 ${largeArc} 1 ${outEndOuter.x.toFixed(2)} ${outEndOuter.y.toFixed(2)}`,
            `L ${outEndTip.x.toFixed(2)} ${outEndTip.y.toFixed(2)}`,
            `L ${outEndInner.x.toFixed(2)} ${outEndInner.y.toFixed(2)}`,
            `A ${rInner} ${rInner} 0 ${largeArcInner} 0 ${inStartInner.x.toFixed(2)} ${inStartInner.y.toFixed(2)}`,
            `L ${inStartTip.x.toFixed(2)} ${inStartTip.y.toFixed(2)}`,
            'Z'
        ].join(' ');
    }

    function showTooltip(e, text) {
        if (!tooltipEl) return;
        tooltipEl.textContent = text;
        tooltipEl.style.left = `${e.clientX}px`;
        tooltipEl.style.top = `${e.clientY}px`;
        tooltipEl.classList.add('show');
    }

    function moveTooltip(e) {
        if (!tooltipEl || !tooltipEl.classList.contains('show')) return;
        tooltipEl.style.left = `${e.clientX}px`;
        tooltipEl.style.top = `${e.clientY}px`;
    }

    function hideTooltip() {
        if (!tooltipEl) return;
        tooltipEl.classList.remove('show');
    }

    function renderChevronDonut(svgEl, items, options) {
        if (!svgEl) return;
        svgEl.innerHTML = '';

        const rInner = options.rInner ?? 56;
        const rOuter = options.rOuter ?? 102;
        const liftPx = options.liftPx ?? 16;
        const hasData = options.hasData ?? true;

        const validItems = items.filter((it) => Number(it.value) > 0);
        const total = validItems.reduce((acc, it) => acc + Number(it.value), 0);

        if (!hasData || total <= 0) {
            const placeholderPath = document.createElementNS(svgNS, 'path');
            placeholderPath.setAttribute('d', createChevronSegmentPath(0, 360, rInner, rOuter, 0, true));
            placeholderPath.setAttribute('fill', '#e9ecef');
            placeholderPath.setAttribute('class', 'gm-chevron-slice is-placeholder');
            svgEl.appendChild(placeholderPath);
            return;
        }

        const isSingleSegment = validItems.length === 1;
        let currentAngle = -90;

        validItems.forEach((item) => {
            const val = Number(item.value);
            const sweep = isSingleSegment ? 360 : (val / total) * 360;
            const startDeg = currentAngle;
            const endDeg = startDeg + sweep;
            const midDeg = startDeg + sweep / 2;

            const midRad = ((midDeg - 90) * Math.PI) / 180;
            const dx = (Math.cos(midRad) * liftPx).toFixed(2);
            const dy = (Math.sin(midRad) * liftPx).toFixed(2);

            const pathEl = document.createElementNS(svgNS, 'path');
            pathEl.setAttribute(
                'd',
                createChevronSegmentPath(startDeg, endDeg, rInner, rOuter, 7.5, isSingleSegment)
            );
            pathEl.setAttribute('fill', item.color);
            pathEl.setAttribute('class', 'gm-chevron-slice');

            const pct = ((val / total) * 100).toFixed(1);
            const labelText = item.formatTooltip
                ? item.formatTooltip(val, pct)
                : `${item.label}: ${val} (${pct}%)`;

            pathEl.addEventListener('mouseenter', function (e) {
                pathEl.style.transform = `translate(${dx}px, ${dy}px)`;
                pathEl.classList.add('is-active');
                showTooltip(e, labelText);
            });

            pathEl.addEventListener('mousemove', function (e) {
                moveTooltip(e);
            });

            pathEl.addEventListener('mouseleave', function () {
                pathEl.style.transform = 'translate(0px, 0px)';
                pathEl.classList.remove('is-active');
                hideTooltip();
            });

            svgEl.appendChild(pathEl);
            currentAngle = endDeg;
        });
    }

    if (!tooltipEl) return;

    const karboVal     = Number(tooltipEl.dataset.karbo ?? 0);
    const proteinVal   = Number(tooltipEl.dataset.protein ?? 0);
    const lemakVal     = Number(tooltipEl.dataset.lemak ?? 0);
    const totalMakro   = Number(tooltipEl.dataset.totalMakro ?? 0);
    const masukChartVal = Number(tooltipEl.dataset.masuk ?? 0);
    const sisaChartVal  = Number(tooltipEl.dataset.sisaGrafik ?? 0);

    renderChevronDonut(
        document.getElementById('svgChartMakro'),
        [
            {
                label: 'Karbohidrat',
                value: karboVal,
                color: '#ffc107',
                formatTooltip: (val, pct) => `Karbohidrat: ${val.toFixed(1)} g (${pct}%)`
            },
            {
                label: 'Protein',
                value: proteinVal,
                color: '#0dcaf0',
                formatTooltip: (val, pct) => `Protein: ${val.toFixed(1)} g (${pct}%)`
            },
            {
                label: 'Lemak',
                value: lemakVal,
                color: '#dc3545',
                formatTooltip: (val, pct) => `Lemak: ${val.toFixed(1)} g (${pct}%)`
            }
        ],
        {
            hasData: totalMakro > 0,
            rInner: 54,
            rOuter: 98,
            liftPx: 18
        }
    );

    renderChevronDonut(
        document.getElementById('svgChartKalori'),
        [
            {
                label: 'Kalori Masuk',
                value: masukChartVal,
                color: '#198754',
                formatTooltip: (val, pct) => `Kalori Masuk: ${Math.round(val).toLocaleString('id-ID')} Kkal (${pct}%)`
            },
            {
                label: 'Sisa Kuota',
                value: sisaChartVal,
                color: '#adb5bd',
                formatTooltip: (val, pct) => `Sisa Kuota: ${Math.round(val).toLocaleString('id-ID')} Kkal (${pct}%)`
            }
        ],
        {
            hasData: (masukChartVal + sisaChartVal) > 0,
            rInner: 54,
            rOuter: 98,
            liftPx: 18
        }
    );
});