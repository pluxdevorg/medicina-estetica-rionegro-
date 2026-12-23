"""Pagos, webhooks, cupones, inventario y compras simultáneas. Ver README.md."""
from comun import *
import comun as _b,sys
env();setting('wompi_enabled','1');q('update products set stock=100 where id=6');requests.post(K+'/reset',json={});mode(m='up',ref='up')
a=admin();at=lambda:tok(a,'/admin/')
sec('PAGOS')
c,num,r=buy('wompi');tx('ajena-1',ref(num),'APPROVED',cents(num),merchant='pub_test_OTRO_COMERCIO')
q0=requests.post(K+'/mode',json={'ajena':1})
c.get(B+'/pago/wompi/retorno/?id=ajena-1');ok('P1 pago hecho a OTRO comercio no aprueba el pedido',order(num)[0]!='aprobado',order(num))
c,num,r=buy('wompi');tx('sin-m',ref(num),'APPROVED',cents(num),merchant=None);TXNO=_b.requests.get(K+'/v1/transactions/sin-m',headers={'Authorization':'Bearer prv_test_LOCALprivada'}).json()['data'];TXNO['merchant']={};requests.post(K+'/tx',json=TXNO);mode(ref='down');c.get(B+'/pago/wompi/retorno/?id=sin-m');ok('sin dato del comercio y sin poder confirmarlo: espera la notificación firmada',order(num)[0]=='pendiente');mode(ref='up');c.get(B+'/pago/wompi/retorno/?id=sin-m');ok('sin dato del comercio pero en nuestra lista de Wompi: se aprueba',order(num)[0]=='aprobado',order(num))
c,num,r=buy('wompi');tx('mia-1',ref(num),'APPROVED',cents(num));oid=order(num,'id')[0];pg=a.get(B+f'/admin/pedidos/{oid}/').text
frm=dict(re.findall(r'name="(_?[a-z_]+)" value="([^"]*)"',pg))
hook(ev(_b.requests.get(K+'/v1/transactions/mia-1',headers={'Authorization':'Bearer prv_test_LOCALprivada'}).json()['data']))
ok('pago propio aprueba',order(num)[0]=='aprobado')
a.post(B+f'/admin/pedidos/{oid}/',data={'_token':at(),'status':'procesando','payment_status':'pendiente','orig_status':'nuevo','orig_payment_status':'pendiente','admin_notes':'nota'})
ok('P2 pantalla vieja del panel no revierte un pago aprobado',order(num)[0]=='aprobado',order(num))
q(f"update orders set payment_status='aprobado',paid_with='wompi' where id={oid}")
a.post(B+f'/admin/pedidos/{oid}/',data={'_token':at(),'status':'procesando','payment_status':'pendiente','orig_status':'procesando','orig_payment_status':'aprobado'})
ok('P3 un pago confirmado por Wompi no se puede volver a "pendiente" a mano (reabriría el cobro)',order(num)[0]=='aprobado',order(num))
s0=stock();c,num,r=buy('transferencia',qty=3);oid=order(num,'id')[0]
a.post(B+f'/admin/pedidos/{oid}/',data={'_token':at(),'status':'nuevo','payment_status':'rechazado','orig_status':'nuevo','orig_payment_status':'pendiente'});ok('P4 marcar "rechazado" en el panel devuelve el inventario',stock()==s0,(s0,stock()))
a.post(B+f'/admin/pedidos/{oid}/',data={'_token':at(),'status':'nuevo','payment_status':'pendiente','orig_status':'nuevo','orig_payment_status':'rechazado'});ok('P4b volver a "pendiente" lo reserva de nuevo',stock()==s0-3,(s0,stock()))
# cupón de primera compra en paralelo con el mismo correo
q('delete from orders');W=[]
def prep(i):
    x=C();x.post2('/carrito/agregar/',{'producto':6});x.post2('/carrito/cupon/',{'cupon':'PRIMERAVEZ'});return x
X=[prep(i) for i in range(5)];q('delete from login_attempts')
with ThreadPoolExecutor(5) as ex:list(ex.map(lambda x:x.post2('/finalizar-compra/',{'nombre':'Ana','email':'carrera@example.com','telefono':'3009990000','entrega':'recoger','pago':'transferencia','terminos':'1'}),X))
n1=int(q("select count(*) from orders where discount>0")[0]);ok('P5 cupón de primera compra: 5 compras simultáneas dan 1 solo descuento',n1==1,n1)
n2=int(q("select count(*) from orders where customer_email='carrera@example.com'")[0]);ok('P5b límite de 3 pedidos pendientes también en paralelo',n2<=3,n2)
# stock 1 con 8 compras a la vez
q('delete from orders');q('update products set stock=1 where id=6')
X=[prep(i) for i in range(8)]
with ThreadPoolExecutor(8) as ex:list(ex.map(lambda t:t[1].post2('/finalizar-compra/',{'nombre':'Ana','email':f'st{t[0]}@example.com','telefono':f'30011100{t[0]:02d}','entrega':'recoger','pago':'transferencia','terminos':'1'}),enumerate(X)))
ok('última unidad: 8 compras simultáneas venden 1',q("select count(*) from orders")[0]=='1' and stock()==0,(q("select count(*) from orders"),stock()));q('update products set stock=100 where id=6');q('delete from orders')
# doble clic
x=prep(0);D={'nombre':'Ana','email':'doble@example.com','telefono':'3001112299','entrega':'recoger','pago':'transferencia','terminos':'1'}
with ThreadPoolExecutor(4) as ex:list(ex.map(lambda _:x.post2('/finalizar-compra/',D),range(4)))
ok('doble clic en "Confirmar": un solo pedido',q("select count(*) from orders where customer_email='doble@example.com'")[0]=='1',q("select count(*) from orders"))
# webhook
c,num,r=buy('wompi');d=tx('w-1',ref(num),'APPROVED',cents(num))
ok('webhook sin firma: 401',requests.post(B+'/pago/wompi/eventos/',json={'event':'transaction.updated','data':{'transaction':d}}).status_code==401)
p=ev(d,secret='otro');ok('webhook con secreto equivocado: 401',hook(p)==401 and order(num)[0]=='pendiente')
import copy;p=copy.deepcopy(ev(d));p['data']['transaction']['amount_in_cents']=1;ok('webhook con monto alterado: 401',hook(p)==401)
for t in ('[]','null','"x"','{"signature":{"properties":"x","checksum":[1]},"timestamp":1}','{"signature":{"properties":[["a"]],"checksum":"a"},"timestamp":[1],"data":5}','x'*200000):
    r=requests.post(B+'/pago/wompi/eventos/',data=t);ok('webhook basura '+t[:28],r.status_code==401,r.status_code)
p=ev(d)
with ThreadPoolExecutor(8) as ex:R=list(ex.map(lambda _:hook(p),range(8)))
h=q(f"select count(*) from order_history where message like 'Pago aprobado%' and order_id={order(num,'id')[0]}")[0];ok('mismo evento 8 veces a la vez: un solo pago',order(num)[0]=='aprobado' and h=='1',(R,h))
E1=[ev(d) for _ in range(6)]
with ThreadPoolExecutor(6) as ex:list(ex.map(hook,E1))
ok('6 eventos distintos de la misma transacción: sigue uno',q(f"select count(*) from order_history where message like 'Pago aprobado%' and order_id={order(num,'id')[0]}")[0]=='1')
c2,n2,_=buy('wompi');tx('barata',ref(n2),'APPROVED',100);c2.get(B+'/pago/wompi/retorno/?id=barata');ok('pago por menos valor no aprueba',order(n2)[0]=='pendiente')
tx('usd',ref(n2),'APPROVED',cents(n2),cur='USD');c2.get(B+'/pago/wompi/retorno/?id=usd');ok('otra moneda no aprueba',order(n2)[0]=='pendiente')
c2.get(B+'/pago/wompi/retorno/?id=noexiste-123&status=APPROVED');ok('retorno con estado inventado no aprueba',order(n2)[0]=='pendiente')
print('%d/%d'%(_b.n-_b.bad,_b.n))
sys.exit(1 if _b.bad else 0)
