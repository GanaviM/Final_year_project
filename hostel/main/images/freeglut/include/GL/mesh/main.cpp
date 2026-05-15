#include<stdio.h>
#include<GL/glut.h>
#define M 5
#define N 5

static GLfloat theta[3];
static GLint axis =2;
static GLdouble viewer[]={0.5,0.5,5.0};
int y[3][3];

void display()
{
glClear(GL_COLOR_BUFFER_BIT |GL_DEPTH_BUFFER_BIT);
glLoadIdentity();
gluLookAt(viewer[0], viewer[1], viewer[2], 0.0, 0.0,0.0,0.0, 1.0, 0.0);
glRotatef(theta[0], 1.0, 0.0, 0.0);
glRotatef(theta[1], 0.0, 1.0, 0.0);
glRotatef(theta[2], 0.0, 0.0, 1.0);
for(int i=0;i<N-1;i++)
	      for(int j=0;j<M-1;j++)
	        {
		glBegin(GL_POLYGON);
		glColor3f(0.2,0.6,0.3);
			glVertex3i(i, y[i][j],j);
			glVertex3i(i, y[i+1][j],j);
			glVertex3i(i, y[i+1][j+1],j);
			glVertex3i(i, y[i][j+1],j);
		glEnd();
        glutSwapBuffers();
    }
  }

void Reshape(int w,int h)
{
	glViewport(0,0,w,h);
	glMatrixMode(GL_PROJECTION);
	glLoadIdentity();
	if(w<=h)
	     glFrustum(-2.0,2.0,-2.0*(GLfloat)h/(GLfloat)w,2.0*(GLfloat)h/(GLfloat)w,2.0,20.0);
           else
	glFrustum(-2.0,2.0,2.0*(GLfloat)w/(GLfloat)h,2.0*(GLfloat)w/(GLfloat)h,2.0,20.0);

	glMatrixMode(GL_MODELVIEW);
}

void keys(unsigned char key, int x, int y)
{
 if (key=='x')
    viewer[0]-=1.0;
if (key=='X')
    viewer[0]+=1.0;
if (key=='y')
    viewer[1]-=1.0;
if (key=='Y')
    viewer[1]+=1.0;
if (key=='z')
    viewer[2]-=1.0;
if (key=='Z')
    viewer[2]+=1.0;
display();
}


int main(int argc,char**argv)
{
	glutInit(&argc,argv);
	glutInitDisplayMode(GLUT_DOUBLE|GLUT_RGB|GLUT_DEPTH);
	glutInitWindowSize(500,500);
	glutCreateWindow("interactive mesh display");
	glutReshapeFunc(Reshape);
	glutDisplayFunc(display);
     glutKeyboardFunc(keys);
     glEnable(GL_DEPTH_TEST);
	glutMainLoop();
	}


