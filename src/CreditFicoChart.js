// CreditFicoChart.js
import React from 'react';
import {
  LineChart,
  Line,
  XAxis,
  YAxis,
  CartesianGrid,
  Tooltip,
  ResponsiveContainer,
} from 'recharts';

const data = window.myUserData.fico_score_months_report;
const ficoScoreDate = window.myUserData.format_score_date;
const creditReportUrl = window.myUserData.credit_report_url;

function CreditFicoChart() {
  return (
    <div style={{ margin: '0 auto' }}>
      <h3 style={{ textAlign: 'center' }}>Evolución de tu score</h3>
      <p style={{ textAlign: 'center', fontSize: 14, color: '#555' }}>
        Te presentamos evolución de tu Score crediticio<br />
        ¡Continúa así!
      </p>

      <ResponsiveContainer width="100%" height={350}>
        <LineChart data={data} margin={{ top: 20, right: 30, bottom: 5, left: 0 }}>
          <CartesianGrid strokeDasharray="3 3" vertical={false} />
          <XAxis
            dataKey="month"
            tickMargin={10}
            padding={{ left: 20, right: 20 }}
            tick={{ fontSize: 11 }}
          />
          <YAxis
            domain={[456, 760]}
            tickMargin={10}
            tick={{ fontSize: 11 }}
          />
          <Tooltip
            contentStyle={{ fontSize: '15px', padding: '6px' }} // entire tooltip box
            itemStyle={{ fontSize: '15px', marginBottom: '4px' }} // each row inside
            labelStyle={{ fontSize: '15px', marginBottom: '6px' }} // label (usually date/month)
          />
          <Line
            type="monotone"
            dataKey="score"
            stroke="#00D21C"
            strokeWidth={3}
            dot={{ stroke: '#00D21C', strokeWidth: 2, r: 5, fill: '#BDF2C4' }}
          />
        </LineChart>
      </ResponsiveContainer>

      <div className="chartDateAndAction">
        Actualizado: {ficoScoreDate}
        <a href={creditReportUrl}>Informe de crédito</a>
      </div>
      <p style={{ textAlign: 'center', fontSize: 14 }}>
        ¿Dudas sobre tu información reportada por Buró?{' '}
        <span style={{ background: '#E6FAEC', padding: '2px 6px', borderRadius: 4 }}>ACLARACIÓN</span>
      </p>
    </div>
  );
}

export default CreditFicoChart;
