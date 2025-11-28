#!/bin/bash

arquivo="teste.csv"
soma=0
contador=0
valores=()

# Lê o CSV separado por vírgula
while IFS=',' read -r total gorjeta genero fumante dia refeicao numero_pessoas; do
    # Remove espaços e caracteres estranhos
    gorjeta=$(echo "$gorjeta" | tr -d '\r' | xargs)
    # Pula o cabeçalho e só soma números
    if [[ "$gorjeta" =~ ^[0-9.]+$ ]]; then
        valores+=("$gorjeta")
        soma=$(echo "$soma + $gorjeta" | bc)
        contador=$((contador+1))
    fi
done < "$arquivo"

if [[ $contador -gt 0 ]]; then
    # Média
    media=$(echo "scale=5; $soma / $contador" | bc)

    # Variância (populacional)
    soma_quadrados=0
    for v in "${valores[@]}"; do
        diff=$(echo "$v - $media" | bc)
        quad=$(echo "$diff * $diff" | bc)
        soma_quadrados=$(echo "$soma_quadrados + $quad" | bc)
    done
    variancia=$(echo "scale=5; $soma_quadrados / $contador" | bc)

    # Desvio padrão
    desvio=$(echo "scale=5; sqrt($variancia)" | bc -l)

    echo "Média das gorjetas: $media"
    echo "Variância: $variancia"
    echo "Desvio padrão: $desvio"
else
    echo "Nenhum dado válido encontrado."
fi

