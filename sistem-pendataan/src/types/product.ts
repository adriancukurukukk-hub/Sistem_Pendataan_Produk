export type ProductCategory =
  | 'AI'
  | 'Machine Learning'
  | 'AIoT'
  | 'Robotika'
  | 'Software & Applications'
  | 'Interactive Media & Games';

export type DevelopmentStatus =
  | 'Concept'
  | 'Prototype'
  | 'Testing'
  | 'Revision'
  | 'Completed'
  | 'Not Completed'
  | 'Inactive';

export type HakiStatus =
  | 'Terverifikasi HAKI'
  | 'Dalam proses pengajuan'
  | 'Belum memiliki HAKI';

export type FundingSource = 'Mandiri' | 'AI Center';

export type AssetOwnership = 'Kampus' | 'Pribadi' | 'Bersama';

export interface TeamMember {
  id: string;
  name: string;
  role: string;
  contribution: string;
  initials: string;
}

export interface GalleryItem {
  id: string;
  title: string;
  caption: string;
  image?: string;
  plateType?: 'surveillance' | 'prediction' | 'architecture' | 'hardware' | 'telemetry' | 'vision';
}

export interface WorkingPrinciple {
  input: string;
  process: string;
  system: string;
  output: string;
  final_result: string;
}

export interface Product {
  id: number;
  product_id: string;
  name: string;
  slug: string;
  category: ProductCategory;
  short_description: string;
  description: {
    background: string;
    problem: string;
    concept: string;
    technologies: string[];
    advantages: string[];
  };
  main_function_summary: string;
  main_function: string[];
  working_principle: WorkingPrinciple;
  image: string | null;
  plateType?: 'surveillance' | 'prediction';
  gallery: GalleryItem[];
  video_url: string | null;
  video_title?: string;
  video_duration?: string;
  development_team: {
    name: string;
    description: string;
    task_distribution: string;
    members: TeamMember[];
  };
  development_start_date: string;
  development_end_date: string | null;
  engineer: string;
  responsible_team: {
    name: string;
    position: string;
    division: string;
    role: string;
    responsibility: string;
  };
  affiliation: {
    institution: string;
    university: string;
    laboratory: string;
    research_partners: string[];
    organizations: string[];
  };
  haki_status: HakiStatus;
  haki_number: string | null;
  haki_type: string | null;
  haki_holder: string | null;
  haki_date: string | null;
  development_status: DevelopmentStatus;
  development_progress_note: string;
  funding_source: FundingSource;
  funding_note: string;
  asset_ownership: AssetOwnership;
  asset_owner: string;
  asset_note: string;
  is_featured: boolean;
  published_at: string;
  created_at: string;
  updated_at: string;
}

export type AppRoute =
  | { page: 'home' }
  | { page: 'catalog' }
  | { page: 'detail'; slug: string };
