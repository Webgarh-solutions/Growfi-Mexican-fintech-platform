import React from 'react';

function ScoreGauge({ ficoScore = 600, min = 456, max = 900 }) {
  const radius = 130;
  const centerX = 150;
  const centerY = 150;

  const clampedScore = Math.max(min, Math.min(ficoScore, max));
  const percentage = (clampedScore - min) / (max - min);
  const angle = 180 - percentage * 180;

  const angleRad = (Math.PI * angle) / 180;
  const dotX = centerX + radius * Math.cos(angleRad);
  const dotY = centerY - radius * Math.sin(angleRad);

  const polarToCartesian = (cx, cy, r, angleInDeg) => {
    const rad = (Math.PI / 180) * angleInDeg;
    return {
      x: cx + r * Math.cos(rad),
      y: cy - r * Math.sin(rad),
    };
  };

  const describeArc = (startAngle, endAngle) => {
    const start = polarToCartesian(centerX, centerY, radius, startAngle);
    const end = polarToCartesian(centerX, centerY, radius, endAngle);
    const largeArcFlag = endAngle - startAngle > 180 ? 1 : 0;

    return `M ${start.x} ${start.y} A ${radius} ${radius} 0 ${largeArcFlag} 1 ${end.x} ${end.y}`;
  };

  // Define segment gradient transitions
  const segments = [
    { start: 178, end: 142, from: 'red', to: 'orange', id: 'grad1' },
    { start: 142, end: 106, from: 'orange', to: 'yellow', id: 'grad2' },
    { start: 106, end: 70, from: 'yellow', to: 'lightgreen', id: 'grad3' },
    { start: 70, end: 34, from: 'lightgreen', to: 'green', id: 'grad4' },
    { start: 34, end: 2, from: 'green', to: 'green', id: 'grad5' },
  ];

  return (
    <svg viewBox="0 0 300 180" width="100%" height="100%">
      <defs>
        {segments.map(({ from, to, id }) => (
          <linearGradient id={id} key={id} x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" stopColor={from} />
            <stop offset="100%" stopColor={to} />
          </linearGradient>
        ))}
      </defs>

      {/* Background arc */}
      <path
        d={describeArc(180, 0)}
        stroke="#eee"
        strokeWidth="18"
        fill="none"
        strokeLinecap="round"
      />

      {/* Colored arc segments with gradient */}
      {segments.map((seg, idx) => (
        <path
          key={idx}
          d={describeArc(seg.start, seg.end)}
          stroke={`url(#${seg.id})`}
          strokeWidth="18"
          fill="none"
          strokeLinecap={idx === 0 || idx === segments.length - 1 ? 'round' : 'butt'}
        />
      ))}

      {/* Moving dot */}
      <circle cx={dotX} cy={dotY} r="8" fill="#ccc" stroke="#fff" strokeWidth="2" />

      {/* Labels */}
      <text x="150" y="80" textAnchor="middle" fontWeight="bold" fontSize="14" fill="#444">
        Puntuación total
      </text>
      <text x="150" y="115" textAnchor="middle" fontSize="36" fontWeight="bold" fill="#444">
        {clampedScore}
      </text>

      {/* Min/Max labels */}
      <text x="20" y="170" textAnchor="middle" fontSize="16" fontWeight="bold" fill="red">
        {min}
      </text>
      <text x="280" y="170" textAnchor="middle" fontSize="16" fontWeight="bold" fill="green">
        {max}
      </text>
    </svg>
  );
}

export default ScoreGauge;
