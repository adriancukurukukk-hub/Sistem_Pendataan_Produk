import React from 'react';

const UCIC_LOGO_SRC = '/assets/aistudio/Logo_AI_Center_UCIC_a8025d2e.png';

interface AiCenterLogoMarkProps {
  className?: string;
  variant?: 'full' | 'icon';
}

export const AiCenterLogoMark: React.FC<AiCenterLogoMarkProps> = ({
  className = 'h-8 w-auto',
  variant = 'icon',
}) => {
  if (variant === 'full') {
    return (
      <img
        src={UCIC_LOGO_SRC}
        alt="UCIC AI Center Logo"
        className={`object-contain select-none ${className}`}
      />
    );
  }

  return (
    <div className={`overflow-hidden rounded-lg shrink-0 ${className}`}>
      <img
        src={UCIC_LOGO_SRC}
        alt="UCIC AI Center Logo"
        className="h-full w-auto max-w-none select-none"
      />
    </div>
  );
};

export const AiCenterHeroEmblem: React.FC = () => {
  return (
    <div className="w-44 h-44 sm:w-56 sm:h-56 overflow-hidden rounded-[26px] sm:rounded-[34px] shrink-0">
      <img
        src={UCIC_LOGO_SRC}
        alt="UCIC AI Center Logo"
        className="h-full w-auto max-w-none select-none"
      />
    </div>
  );
};
