import { mkdir, unlink, writeFile } from 'fs/promises';
import path from 'path';
import { randomBytes } from 'crypto';

export type UploadFolder = 'gallery' | 'services';

const ALLOWED_EXT = new Set(['.jpg', '.jpeg', '.png', '.webp', '.gif']);
const ALLOWED_MIME = new Set([
  'image/jpeg',
  'image/jpg',
  'image/pjpeg',
  'image/png',
  'image/webp',
  'image/gif',
  'application/octet-stream',
  '',
]);

function extensionFromFile(file: File): string | null {
  const ext = path.extname(file.name).toLowerCase();
  if (ALLOWED_EXT.has(ext)) return ext === '.jpeg' ? '.jpg' : ext;
  return null;
}

function isAllowedImage(file: File): boolean {
  const ext = extensionFromFile(file);
  if (!ext) return false;
  if (ALLOWED_MIME.has(file.type)) return true;
  if (!file.type || file.type === 'application/octet-stream') return true;
  return false;
}

export function isUploadPath(url: string, folder?: UploadFolder) {
  if (folder) return url.startsWith(`/uploads/${folder}/`);
  return /^\/uploads\/(gallery|services)\//.test(url);
}

export async function saveUploadedImage(file: File, folder: UploadFolder): Promise<string> {
  if (!isAllowedImage(file)) {
    throw new Error('Alleen JPG, PNG, WebP of GIF is toegestaan.');
  }
  if (file.size > 5 * 1024 * 1024) {
    throw new Error('Afbeelding mag maximaal 5 MB zijn.');
  }

  const ext = extensionFromFile(file) ?? '.jpg';
  const filename = `${Date.now()}-${randomBytes(6).toString('hex')}${ext}`;
  const uploadDir = path.join(process.cwd(), 'public', 'uploads', folder);
  await mkdir(uploadDir, { recursive: true });

  const bytes = await file.arrayBuffer();
  await writeFile(path.join(uploadDir, filename), Buffer.from(bytes));
  return `/uploads/${folder}/${filename}`;
}

export async function deleteUploadedImage(imageUrl: string) {
  if (!isUploadPath(imageUrl)) return;
  const filePath = path.join(process.cwd(), 'public', imageUrl.replace(/^\//, ''));
  try {
    await unlink(filePath);
  } catch {
    // File may already be gone
  }
}

/** @deprecated use saveUploadedImage(file, 'gallery') */
export const saveGalleryImage = (file: File) => saveUploadedImage(file, 'gallery');
/** @deprecated use deleteUploadedImage */
export const deleteGalleryImageFile = deleteUploadedImage;
export const isGalleryUploadPath = (url: string) => isUploadPath(url, 'gallery');
