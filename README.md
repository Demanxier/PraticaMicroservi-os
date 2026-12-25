# Prática de Containers e Load Balancing (Docker + Nginx + PHP + MySQL)

![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=flat-square&logo=docker&logoColor=white)
![Nginx](https://img.shields.io/badge/Nginx-Proxy-009639?style=flat-square&logo=nginx&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8-4479A1?style=flat-square&logo=mysql&logoColor=white)

Laboratório prático de conteinerização inspirado no desafio da DIO: um proxy reverso em **Nginx** distribuindo requisições para instâncias **PHP** que gravam o `hostname` do container responsável em um banco **MySQL** (`banco.sql`), permitindo enxergar o balanceamento de carga funcionando na prática.

## Arquitetura do lab

```mermaid
flowchart LR
    U["Navegador / curl (:4500)"] --> N["Nginx (Proxy Reverso)"]
    N --> P1["Container PHP"]
    P1 --> DB[("MySQL (tabela dados)")]
```

## Como rodar com Docker Compose

```bash
git clone https://github.com/Demanxier/PraticaMicroservi-os.git
cd PraticaMicroservi-os

cp .env.example .env
# Ajuste os IPs/nomes de serviço no nginx.conf (ex.: app:80) para uso local em Docker Compose
docker compose up -d --build
```

> **Nota:** o `nginx.conf` original guarda os IPs internos usados no laboratório em cluster AWS (`172.31.0.x`). Para rodar apenas com Docker Compose local, troque os entries do bloco `upstream all` para `server app:80;`.

## Licença

MIT — veja [LICENSE](LICENSE).
