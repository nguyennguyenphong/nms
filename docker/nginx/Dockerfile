
FROM node:22-alpine AS asset-builder

WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci

COPY . .
RUN npm run build

FROM nginx:alpine

# Update Alpine packages to receive available security fixes.
RUN apk update \
    && apk upgrade --no-cache

COPY docker/nginx/default.conf /etc/nginx/conf.d/default.conf
COPY --from=asset-builder /app/public /var/www/public

RUN ln -s /var/www/storage/app/public /var/www/public/storage

EXPOSE 80

CMD ["nginx", "-g", "daemon off;"]
