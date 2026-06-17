FROM node:24-alpine AS frontend

WORKDIR /app

COPY package*.json .

RUN npm install &&  npm run build

FROM node:24-alpine AS frontend-dev

WORKDIR /app

COPY package*.json .

RUN npm install

CMD ["npm", "run", "watch"]
