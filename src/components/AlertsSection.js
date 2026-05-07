// AlertsSection.js
import React from 'react';

function AlertsSection({ alerts }) {
  if (!Array.isArray(alerts) || alerts.length === 0) return null;

  return (
    <div className="accordion-item">
      <h2 className="accordion-header" id="headingOne6">
        <button
          className="accordion-button collapsed d-flex justify-content-between align-items-center tab-heading"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#collapseOne6"
          aria-expanded="false"
          aria-controls="collapseOne6"
        >
          <p className="text-start">Alertas</p>
          <p className="text-percentage" style={{ color: '#dc3545' }}>{alerts.length}</p>
        </button>
      </h2>

      <div
        id="collapseOne6"
        className="accordion-collapse collapse"
        aria-labelledby="headingOne6"
        data-bs-parent="#historyAccordion"
      >
        <div className="accordion-body">
          {alerts.map((alert, index) => (
            <div key={index} className="row text-center">
              <div className="col">
                <div className="alert alert-warning d-flex align-items-center justify-content-center mb-2">
                  <span role="img" aria-label="icon" style={{ marginRight: '10px' }}>⚠️</span>
                  <span>{alert.uiMessage}</span>
                </div>
              </div>
            </div>
          ))}
        </div>
      </div>
    </div>
  );
}

export default AlertsSection;
