export interface SocialLink {
    label: string;
    description?: string | null;
    url: string;
}

export interface Profile {
    name: string;
    title: string;
    tagline: string | null;
    summary: string;
    email: string;
    phone: string | null;
    location: string | null;
    socials: SocialLink[];
    avatar_path: string | null;
    og_image_path: string | null;
}

export interface Experience {
    id: number;
    role: string;
    company: string;
    location: string | null;
    period: string;
    start_label: string;
    end_label: string | null;
    is_current: boolean;
    bullets: string[];
}

export interface SkillItem {
    id: number;
    name: string;
}

export interface SkillGroup {
    id: number;
    name: string;
    skills: SkillItem[];
}

export interface EducationItem {
    id: number;
    title: string;
    institution: string | null;
    year: string;
    description: string | null;
}

export interface ProjectItem {
    id: number;
    slug: string;
    name: string;
    summary: string;
    tags: string[];
    is_featured: boolean;
    external_url: string | null;
}

export interface CvMeta {
    version_label: string;
    download_url: string;
    file_size: number;
}

export interface HomePageProps {
    profile: Profile;
    experiences: Experience[];
    skill_groups: SkillGroup[];
    education: EducationItem[];
    projects: ProjectItem[];
    cv: CvMeta | null;
}

export interface SharedAppProps {
    app: {
        name: string;
        url: string;
    };
    flash: {
        contact_status: string | null;
    };
    chat: {
        enabled: boolean;
        endpoint: string;
    };
    [key: string]: unknown;
}

export interface ChatMessage {
    role: 'user' | 'assistant';
    content: string;
}
