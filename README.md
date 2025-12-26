## 🏃 Meus Comandos Rápidos

### 📤 IMPORTAR treinos para o Garmin Connect
```bash
docker compose run -v /tmp/garmin-auth:/tmp/garmin-auth garmin ./bin/console garmin:workout treinos/semana2.csv
```

### 🗑️ DELETAR treinos do Garmin Connect
```bash
docker compose run -v /tmp/garmin-auth:/tmp/garmin-auth garmin ./bin/console garmin:workout treinos/semana2.csv -X
```

### 🔄 DELETAR e REIMPORTAR (quando corrigir o CSV)
```bash
docker compose run -v /tmp/garmin-auth:/tmp/garmin-auth garmin ./bin/console garmin:workout treinos/semana2.csv -x
```

### 👀 TESTAR sem enviar (dry-run)
```bash
docker compose run -v /tmp/garmin-auth:/tmp/garmin-auth garmin ./bin/console garmin:workout treinos/semana2.csv --dry-run
```

### 🔨 REBUILD do container (após alterar CSV)
```bash
docker compose build garmin --no-cache
```

> **Nota:** Substitua `semana2.csv` pelo nome do seu arquivo (ex: `semana2.csv`)

---