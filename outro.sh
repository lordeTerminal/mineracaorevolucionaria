#!/bin/bash

arquivo="teste.csv"
soma=0
contador=0

while IFS=',' read -r coluna1 coluna2 coluna3 coluna4 coluna5 coluna6 coluna7; do
    # Remove espaços e caracteres estranhos
    coluna2=$(echo "$coluna2" | tr -d '\r' | xargs)
    # Pula o cabeçalho e só soma números
    if [[ "$coluna2" =~ ^[0-9.]+$ ]]; then
        soma=$(echo "$soma + $coluna2" | bc)
        contador=$((contador+1))
    fi
done < "$arquivo"

if [[ $contador -gt 0 ]]; then
    media=$(echo "scale=2; $soma / $contador" | bc)
    echo "Média: $media"
else
    echo "Nenhum dado válido encontrado."
fi

