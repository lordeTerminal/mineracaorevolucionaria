#!/bin/bash
#

arquivo="teste.csv"

soma=0
contador=0

while IFS=',' read -r coluna1 coluna2 coluna3 coluna4 coluna5 coluna6 coluna7; do
#	if [[ "$coluna2" != "gorjeta" ]]; then
        if [[ "$coluna2" =~ ^[0-9.]+$ ]]; then

		soma=$(echo "$soma + $coluna2" | bc)
		contador=$((contador+1))
	fi
done < "$arquivo"
media=$(echo "scale=2; $soma / $contador" | bc)

echo "Media: $media"

