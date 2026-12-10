import React, { useState } from 'react';
import { Cpu } from 'lucide-react';

interface ProductMediaVisualProps {
  image?: string | null;
  plateType?: 'surveillance' | 'prediction' | 'architecture' | 'hardware' | 'telemetry' | 'vision';
  alt: string;
  aspectClass?: string;
  className?: string;
}

const TechnicalVectorPlate: React.FC<{
  type: NonNullable<ProductMediaVisualProps['plateType']>;
  title: string;
}> = ({ type, title }) => {
  return (
    <div className="w-full h-full bg-[#F4F6F8] flex flex-col justify-between p-5 select-none relative overflow-hidden">
      {/* Fine grid */}
      <div
        className="absolute inset-0 opacity-50 pointer-events-none"
        style={{
          backgroundImage:
            'linear-gradient(to right, #E2E8F0 1px, transparent 1px), linear-gradient(to bottom, #E2E8F0 1px, transparent 1px)',
          backgroundSize: '24px 24px',
        }}
      />

      <div className="relative z-10 flex items-center justify-between text-[11px] font-mono-tabular text-[#7B8794]">
        <span className="uppercase tracking-wider font-medium text-[#102A43]">{type} schematic</span>
        <span>AI CENTER LAB</span>
      </div>

      <div className="relative z-10 flex-1 flex items-center justify-center my-2">
        {type === 'surveillance' && (
          <svg viewBox="0 0 320 170" className="w-full max-w-[280px] h-auto" fill="none">
            <rect x="16" y="18" width="132" height="88" rx="6" fill="#FFFFFF" stroke="#102A43" strokeWidth="1.5" />
            <rect x="172" y="18" width="132" height="88" rx="6" fill="#FFFFFF" stroke="#102A43" strokeWidth="1.5" />
            <polygon points="34,88 70,42 126,48 130,88" fill="#2878D0" fillOpacity="0.14" stroke="#2878D0" strokeWidth="1.5" strokeDasharray="3 3" />
            <rect x="64" y="48" width="24" height="34" rx="2" stroke="#102A43" strokeWidth="1.5" />
            <circle cx="76" cy="56" r="4" fill="#2878D0" />
            <path d="M192 80C214 60 238 72 282 42" stroke="#2878D0" strokeWidth="2" strokeLinecap="round" />
            <rect x="242" y="34" width="22" height="30" rx="2" stroke="#102A43" strokeWidth="1.5" />
            <rect x="46" y="122" width="228" height="32" rx="6" fill="#102A43" />
            <text x="160" y="142" textAnchor="middle" fill="#FFFFFF" fontSize="10" fontFamily="monospace">
              MULTI-STREAM RTSP + BYTETRACK ENGINE
            </text>
          </svg>
        )}

        {type === 'prediction' && (
          <svg viewBox="0 0 320 170" className="w-full max-w-[280px] h-auto" fill="none">
            <rect x="18" y="20" width="284" height="128" rx="8" fill="#FFFFFF" stroke="#CBD5E1" strokeWidth="1.5" />
            <line x1="42" y1="120" x2="280" y2="120" stroke="#CBD5E1" strokeWidth="1.2" />
            <line x1="42" y1="40" x2="42" y2="120" stroke="#CBD5E1" strokeWidth="1.2" />
            {/* Confidence band */}
            <polygon
              points="180,74 218,60 250,48 278,40 278,76 250,82 218,88 180,96"
              fill="#2878D0"
              fillOpacity="0.15"
            />
            {/* Historical curve */}
            <path
              d="M46 106L78 92L112 98L146 78L180 84"
              stroke="#102A43"
              strokeWidth="2.5"
              strokeLinecap="round"
              strokeLinejoin="round"
            />
            {/* Forecast curve */}
            <path
              d="M180 84L218 74L250 65L278 58"
              stroke="#2878D0"
              strokeWidth="2.5"
              strokeDasharray="4 4"
              strokeLinecap="round"
            />
            <circle cx="180" cy="84" r="4.5" fill="#2878D0" />
            <text x="52" y="34" fill="#102A43" fontSize="9.5" fontFamily="monospace" fontWeight="600">
              ENSEMBLE TIME-SERIES FORECAST (SHAP)
            </text>
          </svg>
        )}

        {(type === 'architecture' || type === 'hardware' || type === 'telemetry' || type === 'vision') && (
          <svg viewBox="0 0 320 170" className="w-full max-w-[280px] h-auto" fill="none">
            <rect x="18" y="48" width="76" height="68" rx="6" fill="#FFFFFF" stroke="#102A43" strokeWidth="1.5" />
            <rect x="122" y="48" width="76" height="68" rx="6" fill="#102A43" />
            <rect x="226" y="48" width="76" height="68" rx="6" fill="#FFFFFF" stroke="#2878D0" strokeWidth="1.5" />
            <path d="M94 82H122" stroke="#2878D0" strokeWidth="2" markerEnd="url(#arrow)" />
            <path d="M198 82H226" stroke="#2878D0" strokeWidth="2" />
            <circle cx="108" cy="82" r="3" fill="#2878D0" />
            <circle cx="212" cy="82" r="3" fill="#2878D0" />
            <text x="56" y="86" textAnchor="middle" fill="#102A43" fontSize="10" fontFamily="monospace">
              SENSOR
            </text>
            <text x="160" y="86" textAnchor="middle" fill="#FFFFFF" fontSize="10" fontFamily="monospace">
              AI CORE
            </text>
            <text x="264" y="86" textAnchor="middle" fill="#2878D0" fontSize="10" fontFamily="monospace">
              OUTPUT
            </text>
          </svg>
        )}
      </div>

      <div className="relative z-10 text-xs font-medium text-[#202A35] truncate">{title}</div>
    </div>
  );
};

export const ProductMediaVisual: React.FC<ProductMediaVisualProps> = ({
  image,
  plateType,
  alt,
  aspectClass = 'aspect-[4/3]',
  className = '',
}) => {
  const [hasError, setHasError] = useState(false);

  return (
    <div className={`relative w-full ${aspectClass} bg-[#F4F6F8] overflow-hidden ${className}`}>
      {image && !hasError ? (
        <img
          src={image}
          alt={alt}
          referrerPolicy="no-referrer"
          onError={() => setHasError(true)}
          className="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
        />
      ) : plateType ? (
        <TechnicalVectorPlate type={plateType} title={alt} />
      ) : (
        <div className="w-full h-full flex flex-col items-center justify-center p-6 text-center bg-gradient-to-br from-[#F4F6F8] to-[#E9EEF4]">
          <Cpu className="w-10 h-10 text-[#102A43]/60 mb-2" />
          <span className="text-xs font-medium text-[#202A35] line-clamp-2">{alt}</span>
        </div>
      )}
    </div>
  );
};
