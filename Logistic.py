import pandas as pd
from sklearn.model_selection import train_test_split
from sklearn.linear_model import LogisticRegression

d = pd.DataFrame({
'hrs':[1,2,3,4,5,6],
'pass':[0,0,0,1,1,1]
})

x = d[['hrs']]
y = d['pass']

xtr,xte,ytr,yte = train_test_split(x,y,test_size=0.3,random_state=0)

m = LogisticRegression()
m.fit(xtr,ytr)

p = m.predict(xte)

print(p)