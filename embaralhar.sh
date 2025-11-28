#!/bin/bash

arquivo="/var/www/html/mineracao/teste.csv"
temp="/var/www/html/mineracao/temp.csv"

# Garante que o arquivo existe
if [[ ! -f "$arquivo" ]]; then
    echo "Arquivo $arquivo não encontrado!"
    exit 1
fi

# Pega o cabeçalho
head -n 1 "$arquivo" > "$temp"

# Embaralha o resto e coloca no novo arquivo
tail -n +2 "$arquivo" | shuf >> "$temp"

# Verifica se o temp foi criado com sucesso
if [[ -f "$temp" ]]; then
    # Substitui o original copiando e removendo
    cp -f "$temp" "$arquivo"
    rm -f "$temp"
    echo "CSV embaralhado com sucesso!"
else
    echo "Falha ao criar arquivo temp"
    exit 1
fi
