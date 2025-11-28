import sys
import pandas as pd
if len(sys.argv) < 2:
    print("vc precisa passar um argumento no shell")
    sys.exit(1)
csv_file = sys.argv[1]
data = pd.read_csv(csv_file, dtype=str)
for col in data.columns:
    data[col] = data[col].str.strip().str.replace(',','.', regex=False)
    data[col] = pd.to_numeric(data[col], errors='ignore')
num_data = data.select_dtypes(include=["number"])
print(num_data.corr())
print()
if "lucro" in data.columns:
    print("top 5 maioress valores de lucro")
    print(data.sort_values(by="lucro", ascending=False).head(5))


