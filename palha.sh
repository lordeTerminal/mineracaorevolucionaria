#!/bin/bash
#desafio do palha, grandes momentos
#pensei em seguir com sed, mas vamos fazer um loop pra iterar o cut no field, mantendo o delimitador
#sed 's/,//g' teste.csv
#
#tem esse em awk que pode ser que funcione tbm:
#awk -F',' '{for(i=1;i<=NF;i++){printf "%s ", $i}; print ""}' teste.csv
#testar antes de mostrar na aula do mister palha

for i in $(seq 1 7); do
    echo "Coluna $i:"
    cut -d',' -f$i teste.csv
    echo
done


