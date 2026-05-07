// mountReactApps.js
import React from 'react';
import { createRoot } from 'react-dom/client';
import CreditDashboard from './CreditDashboard';
import CreditFicoChart from './CreditFicoChart';

export function mountReactApps() {
  const rootElement = document.getElementById('credit-react-root');
  const ficoChartElement = document.getElementById('credit-fico-chart-react-root');

  if (rootElement) {
    const root = createRoot(rootElement);
    root.render(<CreditDashboard />);
  }

  if (ficoChartElement) {
    const root = createRoot(ficoChartElement);
    root.render(<CreditFicoChart />);
  }
}
