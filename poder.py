#!/usr/bin/env python3

import pandas as pd
import sys
import io

sys.stdout = io.TextIOWrapper(sys.stdout.buffer, encoding="utf-8")
data = pd.read_csv("/var/www/html/mineracao/teste.csv", dtype=str)
for col in data.columns:
    data[col] = data[col].str.strip().str.replace(',','.', regex=False)
    data[col] = pd.to_numeric(data[col], errors='ignore')

print("##########colunass dissponiveis##########")
print(data.columns)
print("#########################################")

print()

num_data = data.select_dtypes(include=["number"])

print("##########correlacao entre variaveiss numericas##########")
print(num_data.corr())
print("#########################################################")
print()
if "lucro" in data.columns:
    print("top 5 maioress valores de lucro")
    print(data.sort_values(by="lucro", ascending=False).head(5))



