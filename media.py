import csv

total_gorjeta = 0
contagem = 0

with open('teste.csv', newline='') as csvfile:
    reader = csv.DictReader(csvfile)  # Lê pelo cabeçalho
    for row in reader:
        gorjeta = float(row['gorjeta'])  # Converte para float
        total_gorjeta += gorjeta
        contagem += 1

media = total_gorjeta / contagem if contagem > 0 else 0
print(f"Média das gorjetas: R$ {media:.2f}")

