#!/bin/bash

arquivo="/var/www/html/mineracao/teste.csv"
temp="/var/www/html/mineracao/temp.csv"

if [[ ! -f "$arquivo" ]]; then
    echo "Arquivo $arquivo não encontrado!"
    exit 1
fi

# Pega cabeçalho
head -n 1 "$arquivo" > "$temp"

# Ordena pela 1ª coluna (total), decrescente
tail -n +2 "$arquivo" | sort -t',' -k1,1nr >> "$temp"

# Substitui o original
if [[ -f "$temp" ]]; then
    cp -f "$temp" "$arquivo"
    rm -f "$temp"
    echo "CSV ordenado em ordem decrescente pelo Total!"
else
    echo "Falha ao criar arquivo temp"
    exit 1
fi
