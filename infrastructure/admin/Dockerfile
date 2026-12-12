FROM node:22-alpine
WORKDIR /app
COPY admin/package*.json ./
RUN npm ci
COPY admin/ ./
CMD ["npm", "run", "dev", "--", "--host", "0.0.0.0"]

