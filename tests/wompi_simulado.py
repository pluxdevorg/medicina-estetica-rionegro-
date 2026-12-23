import json,sys
from http.server import *
from urllib.parse import *
TX={};MODE={'m':'up','ref':'up'};LOG=[]
class H(BaseHTTPRequestHandler):
    def log_message(s,*a):pass
    def out(s,c,d):
        b=json.dumps(d).encode();s.send_response(c);s.send_header('Content-Type','application/json');s.send_header('Content-Length',str(len(b)));s.end_headers();s.wfile.write(b)
    def do_POST(s):
        d=json.loads(s.rfile.read(int(s.headers['Content-Length'])))
        if s.path=='/tx':TX[d['id']]=d
        if s.path=='/mode':MODE.update(d)
        if s.path=='/reset':TX.clear();LOG.clear()
        s.out(200,{'ok':1})
    def do_GET(s):
        u=urlparse(s.path)
        if u.path=='/log':return s.out(200,LOG)
        LOG.append([s.path,s.headers.get('Authorization','')[:9]])
        if MODE['m']=='down':return s.out(503,{})
        if s.headers.get('Authorization')!='Bearer prv_test_LOCALprivada':return s.out(404,{'error':{'type':'NOT_FOUND_ERROR'}})
        if u.path=='/v1/transactions':
            if MODE['ref']=='down':return s.out(403,{})
            r=parse_qs(u.query).get('reference',[''])[0]
            return s.out(200,{'data':[t for t in TX.values() if t['reference']==r]})
        i=u.path.rsplit('/',1)[1]
        return s.out(200,{'data':TX[i]}) if i in TX else s.out(404,{'error':{}})
ThreadingHTTPServer(('127.0.0.1',8099),H).serve_forever()
