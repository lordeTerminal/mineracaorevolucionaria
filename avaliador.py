#!/usr/bin/env python3
import pandas as pd

data = pd.read_csv("teste.csv")

print("head 10")
print(data.head(10))

print("info do dataset")
print(data.info())

print("estatistica descritiva")
print(data.describe())
