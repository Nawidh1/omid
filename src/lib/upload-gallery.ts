import { isUploadPath, saveUploadedImage, deleteUploadedImage } from './upload-image';

export { saveUploadedImage, deleteUploadedImage, isUploadPath };
export const saveGalleryImage = (file: File) => saveUploadedImage(file, 'gallery');
export const deleteGalleryImageFile = deleteUploadedImage;
export const isGalleryUploadPath = (url: string) => isUploadPath(url, 'gallery');
