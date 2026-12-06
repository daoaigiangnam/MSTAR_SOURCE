FROM golang:1.23-alpine AS build
WORKDIR /src
COPY go.mod ./
RUN go mod download
COPY . .
RUN CGO_ENABLED=0 GOOS=linux go build -trimpath -ldflags="-s -w" -o /out/secure-access-gateway .

FROM alpine:3.21
RUN apk add --no-cache ca-certificates tzdata && addgroup -S gateway && adduser -S -G gateway gateway
WORKDIR /app
COPY --from=build /out/secure-access-gateway /usr/local/bin/secure-access-gateway
USER gateway
EXPOSE 8081
ENTRYPOINT ["/usr/local/bin/secure-access-gateway"]
