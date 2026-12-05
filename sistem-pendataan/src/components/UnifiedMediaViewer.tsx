import React, { useEffect, useRef, useState } from 'react';
import {
  ChevronLeft,
  ChevronRight,
  Maximize2,
  Play,
  Pause,
} from 'lucide-react';
import { GalleryItem, Product } from '../types/product';
import { ProductMediaVisual } from './ProductMediaVisual';

interface UnifiedMediaViewerProps {
  product: Product;
  onOpenPhotoLightbox: (galleryIndex: number) => void;
  onOpenVideoModal: () => void;
}

type MediaSlide =
  | {
      kind: 'photo';
      id: string;
      title: string;
      caption: string;
      galleryIndex: number;
      item: GalleryItem;
    }
  | {
      kind: 'video';
      id: string;
      title: string;
      caption: string;
    };

export const UnifiedMediaViewer: React.FC<UnifiedMediaViewerProps> = ({
  product,
  onOpenPhotoLightbox,
  onOpenVideoModal,
}) => {
  const slides: MediaSlide[] = React.useMemo(() => {
    const photoSlides: MediaSlide[] = product.gallery.map((item, idx) => ({
      kind: 'photo',
      id: item.id,
      title: item.title,
      caption: item.caption,
      galleryIndex: idx,
      item,
    }));

    if (photoSlides.length === 0) {
      photoSlides.push({
        kind: 'photo',
        id: 'default-photo',
        title: product.name,
        caption: product.short_description,
        galleryIndex: 0,
        item: {
          id: 'default-photo',
          title: product.name,
          caption: product.short_description,
          image: product.image || undefined,
          plateType: product.plateType,
        },
      });
    }

    if (product.video_url) {
      // Place video right after the primary product photo so users can slide directly to it
      const videoSlide: MediaSlide = {
        kind: 'video',
        id: `video-${product.id}`,
        title: product.video_title || `Video Dokumentasi — ${product.name}`,
        caption: `Dokumentasi Video (${product.video_duration || '01:30'})`,
      };
      return [photoSlides[0], videoSlide, ...photoSlides.slice(1)];
    }

    return photoSlides;
  }, [product]);

  const [activeSlideIdx, setActiveSlideIdx] = useState(0);
  const [isPlaying, setIsPlaying] = useState(true);
  const [touchStartX, setTouchStartX] = useState<number | null>(null);
  const canvasRef = useRef<HTMLCanvasElement>(null);

  const safeIdx = Math.min(activeSlideIdx, slides.length - 1);
  const currentSlide = slides[safeIdx];

  const goPrev = () => {
    setActiveSlideIdx((prev) => (prev - 1 + slides.length) % slides.length);
  };

  const goNext = () => {
    setActiveSlideIdx((prev) => (prev + 1) % slides.length);
  };

  // Inline video simulation rendering when video slide is active
  useEffect(() => {
    if (currentSlide?.kind !== 'video') return;

    let animId: number;
    let tAcc = 0;
    let lastTime = performance.now();

    const drawFrame = (now: number) => {
      const dt = (now - lastTime) / 1000;
      lastTime = now;
      if (isPlaying) {
        tAcc += dt;
      }

      const canvas = canvasRef.current;
      if (canvas) {
        const ctx = canvas.getContext('2d');
        if (ctx) {
          const w = canvas.width;
          const h = canvas.height;
          const t = tAcc;

          ctx.fillStyle = '#0B1E30';
          ctx.fillRect(0, 0, w, h);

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

          const cx = w / 2;
          const cy = h / 2 - 10;

          if (product.category === 'AI') {
            const boxX = cx - 110 + Math.sin(t * 1.4) * 26;
            const boxY = cy - 68 + Math.cos(t * 1.1) * 16;
            ctx.strokeStyle = '#2878D0';
            ctx.lineWidth = 2.5;
            ctx.strokeRect(boxX, boxY, 220, 136);

            ctx.fillStyle = '#2878D0';
            ctx.fillRect(boxX, boxY - 22, 165, 22);
            ctx.fillStyle = '#FFFFFF';
            ctx.font = '600 11px monospace';
            ctx.fillText(`DETECTED: ${product.product_id} [98.4%]`, boxX + 8, boxY - 7);

            const scanY = boxY + ((t * 85) % 136);
            ctx.strokeStyle = 'rgba(56, 189, 248, 0.65)';
            ctx.lineWidth = 1.5;
            ctx.beginPath();
            ctx.moveTo(boxX + 4, scanY);
            ctx.lineTo(boxX + 216, scanY);
            ctx.stroke();
          } else if (product.category === 'Robotika') {
            ctx.strokeStyle = 'rgba(40, 120, 208, 0.35)';
            ctx.lineWidth = 1.5;
            for (let r = 40; r <= 120; r += 40) {
              ctx.beginPath();
              ctx.arc(cx, cy, r, 0, Math.PI * 2);
              ctx.stroke();
            }
            const angle = t * 1.8;
            ctx.strokeStyle = '#38BDF8';
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(cx, cy);
            ctx.lineTo(cx + Math.cos(angle) * 120, cy + Math.sin(angle) * 120);
            ctx.stroke();

            ctx.fillStyle = '#FFFFFF';
            ctx.beginPath();
            ctx.arc(cx, cy, 9, 0, Math.PI * 2);
            ctx.fill();
          } else {
            ctx.strokeStyle = '#38BDF8';
            ctx.lineWidth = 2.5;
            ctx.beginPath();
            for (let x = 50; x < w - 50; x += 6) {
              const y = cy + Math.sin(x * 0.03 + t * 2.5) * 30 + Math.cos(x * 0.07 - t) * 12;
              if (x === 50) ctx.moveTo(x, y);
              else ctx.lineTo(x, y);
            }
            ctx.stroke();
          }

          ctx.fillStyle = 'rgba(255,255,255,0.88)';
          ctx.font = '600 13px sans-serif';
          ctx.fillText(product.name, 22, 32);
          ctx.fillStyle = '#94A3B8';
          ctx.font = '400 11px monospace';
          ctx.fillText(`${product.category}  |  Video Dokumentasi`, 22, 50);
        }
      }

      animId = requestAnimationFrame(drawFrame);
    };

    animId = requestAnimationFrame(drawFrame);
    return () => cancelAnimationFrame(animId);
  }, [currentSlide?.kind, isPlaying, product]);

  return (
    <div
      className="relative rounded-xl overflow-hidden border border-[#E2E8F0] bg-[#F4F6F8] select-none"
      tabIndex={0}
      onKeyDown={(e) => {
        if (e.key === 'ArrowLeft') goPrev();
        if (e.key === 'ArrowRight') goNext();
      }}
      onTouchStart={(e) => setTouchStartX(e.touches[0].clientX)}
      onTouchEnd={(e) => {
        if (touchStartX === null) return;
        const diff = e.changedTouches[0].clientX - touchStartX;
        if (Math.abs(diff) > 40) {
          if (diff > 0) goPrev();
          else goNext();
        }
        setTouchStartX(null);
      }}
    >
      {/* Active Slide Content (16:9) */}
      {currentSlide.kind === 'photo' ? (
        <ProductMediaVisual
          image={currentSlide.item.image}
          plateType={currentSlide.item.plateType}
          alt={currentSlide.title}
          aspectClass="aspect-video"
        />
      ) : (
        <div className="relative aspect-video bg-[#0B1E30]">
          <canvas ref={canvasRef} width={800} height={450} className="w-full h-full block" />
        </div>
      )}

      {/* Left / Right Slide Controls */}
      {slides.length > 1 && (
        <>
          <button
            type="button"
            onClick={goPrev}
            aria-label="Dokumentasi sebelumnya"
            className="absolute left-2.5 top-1/2 -translate-y-1/2 p-2 rounded-lg bg-white/90 text-[#102A43] border border-[#E2E8F0] shadow-sm hover:bg-white transition-colors cursor-pointer"
          >
            <ChevronLeft className="w-4 h-4" />
          </button>
          <button
            type="button"
            onClick={goNext}
            aria-label="Dokumentasi berikutnya"
            className="absolute right-2.5 top-1/2 -translate-y-1/2 p-2 rounded-lg bg-white/90 text-[#102A43] border border-[#E2E8F0] shadow-sm hover:bg-white transition-colors cursor-pointer"
          >
            <ChevronRight className="w-4 h-4" />
          </button>
        </>
      )}

      {/* Unified Bottom Caption + Controls + Dots */}
      <div className="absolute inset-x-0 bottom-0 px-3.5 py-2.5 bg-gradient-to-t from-[#102A43]/90 via-[#102A43]/55 to-transparent flex items-end justify-between gap-3">
        <div className="text-white min-w-0">
          <div className="flex items-center gap-2 text-[11px] text-white/80 font-mono-tabular">
            <span className="font-semibold text-[#7DD3FC]">
              {currentSlide.kind === 'video' ? 'VIDEO' : 'FOTO'}
            </span>
            <span aria-hidden="true">·</span>
            <span>
              {safeIdx + 1} / {slides.length}
            </span>
          </div>
          <p className="text-xs font-semibold truncate mt-0.5">{currentSlide.title}</p>
        </div>

        <div className="flex items-center gap-1.5 shrink-0">
          {/* Slide Dots */}
          {slides.length > 1 && (
            <div className="hidden sm:flex items-center gap-1 mr-1.5">
              {slides.map((s, idx) => (
                <button
                  key={s.id}
                  type="button"
                  onClick={() => setActiveSlideIdx(idx)}
                  aria-label={`Lihat dokumentasi ${idx + 1}: ${s.title}`}
                  className={`h-1.5 rounded-full transition-all cursor-pointer ${
                    idx === safeIdx ? 'w-4 bg-white' : 'w-1.5 bg-white/50 hover:bg-white/80'
                  }`}
                />
              ))}
            </div>
          )}

          {currentSlide.kind === 'video' ? (
            <>
              <button
                type="button"
                onClick={() => setIsPlaying((p) => !p)}
                aria-label={isPlaying ? 'Jeda video' : 'Putar video'}
                className="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg bg-[#2878D0] text-white text-xs font-semibold hover:bg-[#1e60aa] transition-colors cursor-pointer"
              >
                {isPlaying ? <Pause className="w-3.5 h-3.5" /> : <Play className="w-3.5 h-3.5 fill-current" />}
                <span>{isPlaying ? 'Jeda' : 'Putar'}</span>
              </button>
              <button
                type="button"
                onClick={onOpenVideoModal}
                aria-label="Buka pemutar video layar penuh"
                className="p-1.5 rounded-lg bg-white/90 text-[#102A43] hover:bg-white transition-colors cursor-pointer"
              >
                <Maximize2 className="w-4 h-4" />
              </button>
            </>
          ) : (
            <button
              type="button"
              onClick={() => onOpenPhotoLightbox(currentSlide.galleryIndex)}
              aria-label="Perbesar foto dokumentasi"
              className="p-1.5 rounded-lg bg-white/90 text-[#102A43] hover:bg-white transition-colors cursor-pointer"
            >
              <Maximize2 className="w-4 h-4" />
            </button>
          )}
        </div>
      </div>
    </div>
  );
};
