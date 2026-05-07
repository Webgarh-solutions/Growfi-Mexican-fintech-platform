import React, { useState } from 'react';

/**
 * ToggleIconSection Component
 * Renders a plus/minus icon that toggles collapse state for a target element.
 *
 * Props:
 * - toggleIconId: unique ID for the icon element
 * - collapseId: ID of the element to collapse/expand
 */
export default function ToggleIconSection({ toggleIconId, collapseId }) {
  const [isCollapsed, setIsCollapsed] = useState(true);

  const handleToggle = () => {
    setIsCollapsed((prev) => !prev);
  };

  return (
    <div className="col-auto muybueno-clickable">
      <div className="muybueno-section">
        <p>
          <i
            id={toggleIconId}
            className={`bi fs-3 toggle-icon ${
              isCollapsed ? 'bi-plus-lg' : 'bi-dash-lg'
            }`}
            data-bs-toggle="collapse"
            data-bs-target={`#${collapseId}`}
            aria-expanded={!isCollapsed}
            aria-controls={collapseId}
            onClick={handleToggle}
            style={{ cursor: 'pointer' }}
          />
        </p>
      </div>
    </div>
  );
}
