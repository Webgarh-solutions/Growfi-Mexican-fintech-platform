// CreditAgeExperienceSection.js
import React from 'react';

function CreditAgeExperienceSection({ creditAgeYears }) {
  // Determine color class based on the age range
  let ageColorClass = '';
  if (creditAgeYears >= 7) {
    ageColorClass = 'text-success';
  } else if (creditAgeYears >= 3 && creditAgeYears <= 6) {
    ageColorClass = 'text-warning';
  } else if (creditAgeYears >= 0 && creditAgeYears <= 2) {
    ageColorClass = 'text-danger';
  }

  return (
    <div className="accordion-item">
      <h2 className="accordion-header" id="headingOne4">
        <button
          className="accordion-button collapsed d-flex justify-content-between align-items-center tab-heading"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#collapseOne4"
          aria-expanded="false"
          aria-controls="collapseOne4"
        >
          <p className="text-start">Años de experiencia</p>
          <p className={`text-percentage ${ageColorClass}`}>{creditAgeYears}</p>
        </button>
      </h2>

      <div
        id="collapseOne4"
        className="accordion-collapse collapse"
        aria-labelledby="headingOne4"
        data-bs-parent="#historyAccordion"
      >
        <div className="accordion-body">
          <div className="row text-center inside-acc flex-nowrap overflow-auto">
            <div className="col-auto px-2">
              <div className={`deficient ${creditAgeYears >= 0 && creditAgeYears <= 2 ? 'active' : ''}`}>
                <p className="badge-name">Deficiente</p>
                <p>0-2</p>
              </div>
            </div>
            <div className="col-auto px-2">
              <div className={`regular-btn ${creditAgeYears >= 3 && creditAgeYears <= 6 ? 'active' : ''}`}>
                <p className="badge-name">Regular</p>
                <p>3-6</p>
              </div>
            </div>
            <div className="col-auto px-2">
              <div className={`bueno ${creditAgeYears >= 7 ? 'active' : ''}`}>
                <p className="badge-name">Muy Bueno</p>
                <p>7 o más</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}

export default CreditAgeExperienceSection;
