import React, { useEffect, useRef, useState } from 'react';
import { X, Play, Pause, RotateCcw } from 'lucide-react';
import { Product } from '../types/product';

interface VideoDemoModalProps {
  product: Product;
  onClose: () => void;
}

export const VideoDemoModal: React.FC<VideoDemoModalProps> = ({ product, onClose }) => {
  const canvasRef = useRef<HTMLCanvasElement>(null);
  const [isPlaying, setIsPlaying] = useState(true);
  const [progress, setProgress] = useState(0); // 0 to 100

  useEffect(() => {
    const handleEsc = (e: KeyboardEvent) => {
      if (e.key === 'Escape') onClose();
    };
    document.addEventListener('keydown', handleEsc);
    return () => document.removeEventListener('keydown', handleEsc);
  }, [onClose]);

  useEffect(() => {
    let animId: number;
    let lastTime = performance.now();

    const drawFrame = (now: number) => {
      const dt = (now - lastTime) / 1000;
      lastTime = now;

      if (isPlaying) {
        setProgress((prev) => (prev + dt * 8) % 100);
      }

      const canvas = canvasRef.current;
      if (canvas) {
        const ctx = canvas.getContext('2d');
        if (ctx) {
          const w = canvas.width;
          const h = canvas.height;
          const t = now * 0.001;

          // Clean technical studio backdrop
          ctx.fillStyle = '#0B1E30';
          ctx.fillRect(0, 0, w, h);

          // Subtle measurement grid
          ctx.strokeStyle = 'rgba(255, 255, 255, 0.06)';
          ctx.lineWidth = 1;
          for (let x = 0; x < w; x += 40) {
            ctx.beginPath();
            ctx.moveTo(x, 0);
            ctx.lineTo(x, h);
            ctx.stroke();
          }
          for (let y = 0; y < h; y += 40) {
            ctx.beginPath();
            ctx.moveTo(0, y);
            ctx.lineTo(w, y);
            ctx.stroke();
          }

          // Center product visual simulation by category
          const cx = w / 2;
          const cy = h / 2;

          if (product.category === 'AI') {
            // Simulated bounding box detection frame
            const boxX = cx - 120 + Math.sin(t * 1.4) * 30;
            const boxY = cy - 75 + Math.cos(t * 1.1) * 18;
            ctx.strokeStyle = '#2878D0';
            ctx.lineWidth = 2.5;
            ctx.strokeRect(boxX, boxY, 240, 150);

            // Corner ticks
            ctx.fillStyle = '#2878D0';
            ctx.fillRect(boxX, boxY - 22, 170, 22);
            ctx.fillStyle = '#FFFFFF';
            ctx.font = '600 11px monospace';
            ctx.fillText(`DETECTED: ${product.product_id} [98.4%]`, boxX + 8, boxY - 7);

            // Scanning sweep line
            const scanY = boxY + ((t * 90) % 150);
            ctx.strokeStyle = 'rgba(56, 189, 248, 0.65)';
            ctx.lineWidth = 1.5;
            ctx.beginPath();
            ctx.moveTo(boxX + 4, scanY);
            ctx.lineTo(boxX + 236, scanY);
            ctx.stroke();
          } else if (product.category === 'Robotika') {
            // Simulated LiDAR / trajectory path
            ctx.strokeStyle = 'rgba(40, 120, 208, 0.35)';
            ctx.lineWidth = 1.5;
            for (let r = 45; r <= 135; r += 45) {
              ctx.beginPath();
              ctx.arc(cx, cy, r, 0, Math.PI * 2);
              ctx.stroke();
            }
            const angle = t * 1.8;
            ctx.strokeStyle = '#38BDF8';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(cx, cy);
            ctx.lineTo(cx + Math.cos(angle) * 135, cy + Math.sin(angle) * 135);
            ctx.stroke();

            ctx.fillStyle = '#FFFFFF';
            ctx.beginPath();
            ctx.arc(cx, cy, 10, 0, Math.PI * 2);
            ctx.fill();
          } else {
            // AIoT / Sensor waveform telemetry
            ctx.strokeStyle = '#38BDF8';
            ctx.lineWidth = 2.5;
            ctx.beginPath();
            for (let x = 60; x < w - 60; x += 6) {
              const y = cy + Math.sin(x * 0.03 + t * 2.5) * 32 + Math.cos(x * 0.07 - t) * 14;
              if (x === 60) ctx.moveTo(x, y);
              else ctx.lineTo(x, y);
            }
            ctx.stroke();
          }

          // Top HUD caption
          ctx.fillStyle = 'rgba(255,255,255,0.85)';
          ctx.font = '600 13px sans-serif';
          ctx.fillText(product.name, 24, 34);
          ctx.fillStyle = '#94A3B8';
          ctx.font = '400 11px monospace';
          ctx.fillText(`${product.category}  |  ${product.video_title || 'Dokumentasi Pengujian Laboratorium'}`, 24, 54);
        }
      }

      animId = requestAnimationFrame(drawFrame);
    };

    animId = requestAnimationFrame(drawFrame);
    return () => cancelAnimationFrame(animId);
  }, [isPlaying, product]);

  return (
    <div
      className="fixed inset-0 z-50 bg-[#102A43]/80 backdrop-blur-xs flex items-center justify-center p-4"
      role="dialog"
      aria-modal="true"
      aria-label={`Video dokumentasi ${product.name}`}
      onClick={onClose}
    >
      <div
        className="w-full max-w-4xl bg-white rounded-xl border border-[#E2E8F0] overflow-hidden shadow-2xl"
        onClick={(e) => e.stopPropagation()}
      >
        <div className="flex items-center justify-between px-5 py-3.5 border-b border-[#E2E8F0]">
          <div>
            <h3 className="text-sm font-semibold text-[#102A43]">
              {product.video_title || `Dokumentasi Video — ${product.name}`}
            </h3>
            <p className="text-xs text-[#7B8794]">
              {product.product_id} · Durasi {product.video_duration || '01:30'}
            </p>
          </div>
          <button
            type="button"
            onClick={onClose}
            aria-label="Tutup pemutar video"
            className="p-2 rounded-lg text-[#7B8794] hover:text-[#102A43] hover:bg-[#F4F6F8] transition-colors cursor-pointer"
          >
            <X className="w-5 h-5" />
          </button>
        </div>

        <div className="relative aspect-video bg-[#0B1E30]">
          <canvas ref={canvasRef} width={800} height={450} className="w-full h-full block" />
        </div>

        <div className="px-5 py-3.5 bg-[#F4F6F8] border-t border-[#E2E8F0] flex items-center gap-4">
          <button
            type="button"
            onClick={() => setIsPlaying((p) => !p)}
            className="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#102A43] text-white text-xs font-semibold hover:bg-[#2878D0] transition-colors cursor-pointer"
          >
            {isPlaying ? <Pause className="w-3.5 h-3.5" /> : <Play className="w-3.5 h-3.5" />}
            <span>{isPlaying ? 'Jeda' : 'Putar'}</span>
          </button>

          <button
            type="button"
            onClick={() => setProgress(0)}
            aria-label="Ulangi video"
            className="p-1.5 rounded-lg text-[#102A43] hover:bg-white transition-colors cursor-pointer"
          >
            <RotateCcw className="w-4 h-4" />
          </button>

          <div className="flex-1">
            <input
              type="range"
              min={0}
              max={100}
              value={Math.round(progress)}
              onChange={(e) => setProgress(Number(e.target.value))}
              aria-label="Garis waktu video"
              className="w-full accent-[#2878D0] cursor-pointer"
            />
          </div>

          <span className="font-mono-tabular text-xs text-[#7B8794] shrink-0">
            {Math.round(progress)}%
          </span>
        </div>
      </div>
    </div>
  );
};
