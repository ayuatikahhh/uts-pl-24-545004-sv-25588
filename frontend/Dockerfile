# ---------- Stage 1: bangun ----------
# Tahap ini tidak ikut ke image akhir, jadi tidak perlu USER non-root.
FROM node:22.24.0-alpine3.25 AS build
WORKDIR /app

# daftar dependensi DULU (cache), lalu kode
COPY package.json package-lock.json ./
RUN npm ci
COPY . .

# nilai VITE_ ikut tertanam di dist: jangan pernah isi rahasia di sini
ARG VITE_API_URL=/api
ENV VITE_API_URL=$VITE_API_URL
RUN npm run build

# ---------- Stage 2: sajikan ----------
# nginx-unprivileged: image resmi NGINX yang berjalan sebagai user nginx (uid 101).
# Pengguna biasa tidak boleh membuka port di bawah 1024, jadi Nginx mendengar di 8080.
FROM nginx/nginx-unprivileged:1.30.9-alpine3.24
COPY nginx.conf /etc/nginx/conf.d/default.conf
COPY --from=build /app/dist /usr/share/nginx/html

# Image dasar sudah memakai user ini; ditulis ulang agar terlihat jelas di Dockerfile.
USER nginx
EXPOSE 8080
